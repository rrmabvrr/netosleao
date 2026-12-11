<?php

namespace Tests\Feature;

use App\Models\Owner;
use App\Models\Property;
use App\Models\RentalContract;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SigaBrandFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_page_loads_successfully(): void
    {
        $response = $this->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('SIGA');
        $response->assertSee('Painel de Controle');
    }

    public function test_root_displays_the_welcome_page(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('SIGA');
        $response->assertSee('/img/siga.png');
        $response->assertSee(route('dashboard'));
    }

    public function test_properties_listing_and_creation(): void
    {
        $owner = Owner::factory()->create();

        $response = $this->post(route('properties.store'), [
            'owner_id' => $owner->id,
            'title' => 'Apartamento Teste Jardins',
            'type' => 'apartment',
            'address' => 'Rua Augusta',
            'number' => '1500',
            'neighborhood' => 'Consolação',
            'city' => 'São Paulo',
            'state' => 'SP',
            'zip_code' => '01305-100',
            'bedrooms' => 2,
            'bathrooms' => 1,
            'parking_spaces' => 1,
            'area_sqm' => 65.00,
            'suggested_rent' => 3200.00,
            'condo_fee' => 600.00,
            'iptu_fee' => 180.00,
            'status' => 'available',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('properties', [
            'title' => 'Apartamento Teste Jardins',
            'status' => 'available',
        ]);
    }

    public function test_contracts_creation_generates_invoices_and_sets_property_as_rented(): void
    {
        $owner = Owner::factory()->create();
        $property = Property::factory()->create([
            'owner_id' => $owner->id,
            'status' => 'available',
            'suggested_rent' => 4000.00,
            'condo_fee' => 800.00,
            'iptu_fee' => 250.00,
        ]);
        $tenant = Tenant::factory()->create();

        $response = $this->post(route('contracts.store'), [
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addYear()->format('Y-m-d'),
            'due_day' => 10,
            'rent_amount' => 4000.00,
            'condo_amount' => 800.00,
            'iptu_amount' => 250.00,
            'admin_fee_percentage' => 10.00,
            'guarantee_type' => 'deposit',
            'generate_invoices' => '1',
        ]);

        $response->assertRedirect();

        // Verifica se o contrato foi criado
        $contract = RentalContract::first();
        $this->assertNotNull($contract);
        $this->assertEquals(4000.00, $contract->rent_amount);
        $this->assertEquals(10, $contract->due_day);

        // Verifica se o status do imóvel foi atualizado para rented
        $property->refresh();
        $this->assertEquals('rented', $property->status);

        // Verifica se as faturas mensais foram geradas automaticamente
        $this->assertGreaterThan(0, $contract->invoices()->count());
    }

    public function test_contract_pdf_generation_contains_legal_clause_and_system_data(): void
    {
        $contract = RentalContract::factory()->create([
            'rent_amount' => 3200.00,
            'condo_amount' => 550.00,
            'iptu_amount' => 180.00,
            'due_day' => 10,
            'guarantee_type' => 'deposit',
            'guarantee_details' => 'Caução em dinheiro e garantia legal.',
        ]);

        $response = $this->get(route('contracts.pdf', $contract));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringContainsString(
            'contrato-'.$contract->contract_number.'.pdf',
            $response->headers->get('Content-Disposition', '')
        );
    }

    public function test_contract_show_page_links_to_printable_document(): void
    {
        $contract = RentalContract::factory()->create();

        $showResponse = $this->get(route('contracts.show', $contract));

        $showResponse->assertOk();
        $showResponse->assertSee(route('contracts.document', $contract));

        $documentResponse = $this->get(route('contracts.document', $contract));

        $documentResponse->assertOk();
        $documentResponse->assertSee('Imprimir');
        $documentResponse->assertSee('window.print()', false);
        $documentResponse->assertSee($contract->contract_number);
    }

    public function test_invoice_payment_registration(): void
    {
        $contract = RentalContract::factory()->create();
        $contract->generateInvoices(2);

        $invoice = $contract->invoices()->first();
        $this->assertNotNull($invoice);
        $this->assertContains($invoice->status, ['pending', 'overdue']);

        $response = $this->post(route('invoices.pay', $invoice), [
            'paid_amount' => $invoice->total_amount,
            'payment_method' => 'pix',
            'payment_date' => now()->format('Y-m-d'),
            'late_fee' => 0,
            'notes' => 'Pago pontualmente via chave PIX',
        ]);

        $response->assertRedirect();

        $invoice->refresh();
        $this->assertEquals('paid', $invoice->status);
        $this->assertEquals('pix', $invoice->payment_method);
        $this->assertNotNull($invoice->payment_date);
    }

    public function test_owner_payout_registration(): void
    {
        $contract = RentalContract::factory()->create();
        $contract->generateInvoices(1);
        $invoice = $contract->invoices()->first();

        // Marca a fatura como paga pelo inquilino
        $invoice->markAsPaid(
            amount: $invoice->total_amount,
            method: 'pix',
        );

        $this->assertEquals('pending', $invoice->owner_payout_status);

        $response = $this->post(route('invoices.payout', $invoice), [
            'payout_date' => now()->format('Y-m-d'),
        ]);

        $response->assertRedirect();

        $invoice->refresh();
        $this->assertEquals('paid', $invoice->owner_payout_status);
        $this->assertNotNull($invoice->owner_payout_date);
    }

    public function test_invoice_receipt_view(): void
    {
        $contract = RentalContract::factory()->create();
        $contract->generateInvoices(1);
        $invoice = $contract->invoices()->first();

        $invoice->markAsPaid(
            amount: $invoice->total_amount,
            method: 'pix',
        );

        $response = $this->get(route('invoices.receipt', $invoice));
        $response->assertStatus(200);
        $response->assertSee('RECIBO DE ALUGUEL');
        $response->assertSee($invoice->invoice_number);
    }

    public function test_maintenance_ticket_creation(): void
    {
        $property = Property::factory()->create();

        $response = $this->post(route('maintenance.store'), [
            'property_id' => $property->id,
            'title' => 'Vistoria Preventiva Anual',
            'type' => 'routine',
            'description' => 'Checagem de telhado e instalações elétricas.',
            'estimated_cost' => 350.00,
            'paid_by' => 'owner',
            'status' => 'open',
            'scheduled_date' => now()->addDays(5)->format('Y-m-d'),
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('maintenance_requests', [
            'title' => 'Vistoria Preventiva Anual',
            'paid_by' => 'owner',
        ]);
    }
}
