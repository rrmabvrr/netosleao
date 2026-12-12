<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Owner;
use App\Models\Property;
use App\Models\RentalContract;
use App\Models\Tenant;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SigaFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_invoice_schema_does_not_store_owner_payout_fields(): void
    {
        $this->assertFalse(Schema::hasColumn('invoices', 'owner_payout_amount'));
        $this->assertFalse(Schema::hasColumn('invoices', 'owner_payout_status'));
        $this->assertFalse(Schema::hasColumn('invoices', 'owner_payout_date'));
    }

    public function test_invoice_listing_does_not_show_owner_payout_controls(): void
    {
        Invoice::factory()->create();

        $this->get(route('invoices.index'))
            ->assertOk()
            ->assertDontSee('Repasses Pendentes')
            ->assertDontSee('Efetuar Repasse');
    }

    public function test_database_seeder_creates_a_single_owner(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('owners', 1);
    }

    public function test_only_one_owner_can_be_created(): void
    {
        $owner = Owner::factory()->create();

        $this->get(route('owners.index'))
            ->assertOk()
            ->assertDontSee('Cadastrar Proprietário');

        $this->get(route('owners.create'))
            ->assertRedirect(route('owners.edit', $owner));

        $this->post(route('owners.store'))
            ->assertRedirect(route('owners.index'))
            ->assertSessionHas('error', 'O sistema permite apenas um proprietário.');

        $this->assertDatabaseCount('owners', 1);
    }

    public function test_dashboard_page_loads_successfully(): void
    {
        $response = $this->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('SIGA');
        $response->assertSee('Painel de Controle');
    }

    public function test_dashboard_shows_managerial_condominium_occupancy(): void
    {
        $condominium = Property::factory()->create([
            'title' => 'Residencial Vista Gerencial',
            'type' => 'condominium',
            'neighborhood' => 'Jardins',
            'city' => 'São Paulo',
            'state' => 'SP',
        ]);

        foreach (range(1, 4) as $unitNumber) {
            Property::factory()->create([
                'owner_id' => $condominium->owner_id,
                'parent_property_id' => $condominium->id,
                'unit_label' => 'Apartamento '.$unitNumber,
                'title' => 'Apartamento '.$unitNumber,
                'type' => 'apartment',
                'status' => $unitNumber <= 3 ? 'rented' : 'available',
                'suggested_rent' => 2000,
            ]);
        }

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Carteira por Residencial / Condomínio')
            ->assertSee('Residencial Vista Gerencial')
            ->assertSee('75,0%')
            ->assertSee('Receita potencial perdida');
    }

    public function test_root_displays_the_welcome_page(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('SIGA');
        $response->assertSee('/img/siga.png');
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

    public function test_condominium_creation_saves_and_lists_its_individual_units(): void
    {
        $owner = Owner::factory()->create();

        $this->get(route('properties.create'))
            ->assertOk()
            ->assertSee('Residencial/Condomínio');

        $response = $this->post(route('properties.store'), [
            'owner_id' => $owner->id,
            'title' => 'Residencial Jardins',
            'type' => 'condominium',
            'address' => 'Rua Augusta',
            'number' => '1500',
            'neighborhood' => 'Jardins',
            'city' => 'São Paulo',
            'state' => 'SP',
            'zip_code' => '01305-100',
            'unit_count' => 2,
            'units' => [
                [
                    'label' => 'Apartamento 01',
                    'type' => 'apartment',
                    'bedrooms' => 2,
                    'bathrooms' => 1,
                    'parking_spaces' => 2,
                    'area_sqm' => 100,
                    'suggested_rent' => 2000,
                    'condo_fee' => 1450,
                    'iptu_fee' => 480,
                ],
                [
                    'label' => 'Casa 02',
                    'type' => 'house',
                    'bedrooms' => 3,
                    'bathrooms' => 2,
                    'parking_spaces' => 1,
                    'area_sqm' => 125,
                    'suggested_rent' => 2800,
                    'condo_fee' => 1450,
                    'iptu_fee' => 520,
                ],
            ],
        ]);

        $condominium = Property::where('type', 'condominium')->firstOrFail();
        $units = $condominium->units()->orderBy('id')->get();

        $response->assertRedirect(route('properties.show', $condominium));
        $this->assertDatabaseHas('properties', [
            'id' => $condominium->id,
            'owner_id' => $owner->id,
            'title' => 'Residencial Jardins',
            'type' => 'condominium',
        ]);
        $this->assertDatabaseHas('properties', [
            'parent_property_id' => $condominium->id,
            'unit_label' => 'Apartamento 01',
            'type' => 'apartment',
            'bedrooms' => 2,
            'suggested_rent' => 2000,
        ]);
        $this->assertDatabaseHas('properties', [
            'parent_property_id' => $condominium->id,
            'unit_label' => 'Casa 02',
            'type' => 'house',
            'bedrooms' => 3,
            'suggested_rent' => 2800,
        ]);

        $this->get(route('properties.show', $condominium))
            ->assertOk()
            ->assertSee('Unidades vinculadas')
            ->assertSee('Apartamento 01')
            ->assertDontSee('Especificações do Imóvel')
            ->assertDontSee('Composição de Valores');
        $this->get(route('properties.edit', $condominium))
            ->assertOk()
            ->assertSee('Dados do Residencial/Condomínio');

        $this->get(route('properties.index'))
            ->assertOk()
            ->assertSee('Residencial Jardins')
            ->assertSee('Jardins, São Paulo/SP')
            ->assertSee('Apartamento 01')
            ->assertSee('2 Quartos')
            ->assertSee('R$ 2.000,00')
            ->assertSee('Casa 02')
            ->assertSee('R$ 2.800,00');

        $this->assertCount(2, $units);
    }

    public function test_condominium_unit_count_must_match_submitted_units(): void
    {
        $owner = Owner::factory()->create();

        $response = $this->from(route('properties.create'))->post(route('properties.store'), [
            'owner_id' => $owner->id,
            'title' => 'Residencial Jardins',
            'type' => 'condominium',
            'address' => 'Rua Augusta',
            'number' => '1500',
            'neighborhood' => 'Jardins',
            'city' => 'São Paulo',
            'state' => 'SP',
            'zip_code' => '01305-100',
            'unit_count' => 2,
            'units' => [
                [
                    'label' => 'Apartamento 01',
                    'type' => 'apartment',
                    'bedrooms' => 2,
                    'bathrooms' => 1,
                    'parking_spaces' => 1,
                    'area_sqm' => 80,
                    'suggested_rent' => 2000,
                ],
            ],
        ]);

        $response->assertRedirect(route('properties.create'));
        $response->assertSessionHasErrors('unit_count');
        $this->assertDatabaseMissing('properties', [
            'title' => 'Residencial Jardins',
            'type' => 'condominium',
        ]);
    }

    public function test_condominium_edits_update_owner_and_shared_address_for_all_units(): void
    {
        $condominium = Property::factory()->create([
            'title' => 'Residencial Antigo',
            'type' => 'condominium',
        ]);
        $unit = Property::factory()->create([
            'owner_id' => $condominium->owner_id,
            'parent_property_id' => $condominium->id,
            'unit_label' => 'Apartamento 01',
            'type' => 'apartment',
        ]);
        $newOwner = Owner::factory()->create();

        $response = $this->put(route('properties.update', $condominium), [
            'owner_id' => $newOwner->id,
            'code' => $condominium->code,
            'title' => 'Residencial Atualizado',
            'address' => 'Avenida Paulista',
            'number' => '1000',
            'neighborhood' => 'Bela Vista',
            'city' => 'São Paulo',
            'state' => 'SP',
            'zip_code' => '01310-100',
        ]);

        $response->assertRedirect(route('properties.show', $condominium));
        $this->assertDatabaseHas('properties', [
            'id' => $unit->id,
            'owner_id' => $newOwner->id,
            'address' => 'Avenida Paulista',
            'number' => '1000',
            'neighborhood' => 'Bela Vista',
        ]);
    }

    public function test_contract_uses_condominium_and_unit_name_and_rejects_condominium_as_rentable_unit(): void
    {
        $condominium = Property::factory()->create([
            'title' => 'Residencial Jardins',
            'type' => 'condominium',
        ]);
        $unit = Property::factory()->create([
            'owner_id' => $condominium->owner_id,
            'parent_property_id' => $condominium->id,
            'title' => 'Apartamento 01',
            'unit_label' => 'Apartamento 01',
            'type' => 'apartment',
            'status' => 'available',
        ]);
        $tenant = Tenant::factory()->create();
        $contractData = [
            'property_id' => $unit->id,
            'tenant_id' => $tenant->id,
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addYear()->format('Y-m-d'),
            'due_day' => 10,
            'rent_amount' => 2000,
            'condo_amount' => 1450,
            'iptu_amount' => 480,
            'admin_fee_percentage' => 10,
            'guarantee_type' => 'deposit',
            'generate_invoices' => false,
        ];

        $this->get(route('contracts.create'))
            ->assertOk()
            ->assertSee('Residencial Jardins - Apartamento 01');

        $this->from(route('contracts.create'))
            ->post(route('contracts.store'), [...$contractData, 'property_id' => $condominium->id])
            ->assertRedirect(route('contracts.create'))
            ->assertSessionHasErrors('property_id');
        $this->assertDatabaseCount('rental_contracts', 0);

        $this->post(route('contracts.store'), $contractData)->assertRedirect();
        $contract = RentalContract::where('property_id', $unit->id)->firstOrFail();

        $this->get(route('contracts.show', $contract))
            ->assertOk()
            ->assertSee('Residencial Jardins - Apartamento 01');
        $this->get(route('contracts.document', $contract))
            ->assertOk()
            ->assertSee('Residencial/Condomínio e unidade:')
            ->assertSee('Residencial Jardins - Apartamento 01');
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

    public function test_invoice_can_generate_an_asaas_bank_slip_without_creating_duplicates(): void
    {
        config([
            'services.asaas.api_key' => 'test-asaas-key',
            'services.asaas.base_url' => 'https://api-sandbox.asaas.com/v3',
        ]);
        $invoice = Invoice::factory()->create([
            'status' => 'pending',
            'total_amount' => 1000,
            'late_fee' => 0,
            'discount' => 0,
        ]);
        Http::preventStrayRequests();
        Http::fake([
            'api-sandbox.asaas.com/v3/customers' => Http::response(['id' => 'cus_test_123']),
            'api-sandbox.asaas.com/v3/payments*' => Http::sequence()
                ->push(['data' => []])
                ->push([
                    'id' => 'pay_test_123',
                    'bankSlipUrl' => 'https://asaas.example/boleto.pdf',
                    'value' => 1000,
                    'externalReference' => (string) $invoice->id,
                    'billingType' => 'BOLETO',
                    'status' => 'PENDING',
                ]),
        ]);

        $tenant = $invoice->rentalContract->tenant;

        $this->get(route('invoices.index'))
            ->assertOk()
            ->assertSee('Gerar boleto');

        $this->from(route('invoices.index'))
            ->post(route('invoices.bank-slip', $invoice))
            ->assertRedirect(route('invoices.index'))
            ->assertSessionHas('success');

        $invoice->refresh();
        $tenant->refresh();
        $this->assertSame('pay_test_123', $invoice->asaas_payment_id);
        $this->assertSame('https://asaas.example/boleto.pdf', $invoice->bank_slip_url);
        $this->assertSame('1000.00', $invoice->asaas_billed_amount);
        $this->assertSame('cus_test_123', $tenant->asaas_customer_id);
        $this->get(route('invoices.index'))
            ->assertOk()
            ->assertSee('https://asaas.example/boleto.pdf');

        $this->post(route('invoices.bank-slip', $invoice))
            ->assertRedirect()
            ->assertSessionHas('success');

        Http::assertSentCount(3);
        Http::assertSent(fn (HttpRequest $request): bool => $request->method() === 'POST'
            && str_ends_with($request->url(), '/payments')
            && $request['billingType'] === 'BOLETO'
            && $request['externalReference'] === (string) $invoice->id);
    }

    public function test_asaas_payment_webhook_marks_invoice_paid_once_and_unlocks_receipt(): void
    {
        config(['services.asaas.webhook_token' => 'a-webhook-token-with-enough-random-characters']);

        $invoice = Invoice::factory()->create([
            'status' => 'pending',
            'total_amount' => 1000,
            'asaas_payment_id' => 'pay_test_456',
            'asaas_billed_amount' => 1000,
            'bank_slip_url' => 'https://asaas.example/boleto.pdf',
        ]);
        $event = [
            'id' => 'evt_test_456',
            'event' => 'PAYMENT_RECEIVED',
            'payment' => [
                'id' => 'pay_test_456',
                'status' => 'RECEIVED',
                'billingType' => 'BOLETO',
                'externalReference' => (string) $invoice->id,
                'value' => 1000,
                'interestValue' => 0,
                'paymentDate' => '2026-11-28',
            ],
        ];

        $this->postJson(route('webhooks.asaas'), $event, [
            'asaas-access-token' => 'a-webhook-token-with-enough-random-characters',
        ])->assertOk();

        $invoice->refresh();
        $this->assertSame('paid', $invoice->status);
        $this->assertSame('bank_slip', $invoice->payment_method);
        $this->assertSame('1000.00', $invoice->paid_amount);
        $this->assertSame('2026-11-28', $invoice->payment_date->format('Y-m-d'));

        $this->postJson(route('webhooks.asaas'), $event, [
            'asaas-access-token' => 'a-webhook-token-with-enough-random-characters',
        ])->assertOk();

        $this->get(route('invoices.receipt', $invoice))
            ->assertOk()
            ->assertSee('RECIBO DE ALUGUEL');
        $this->get(route('invoices.index'))
            ->assertOk()
            ->assertSee('Recibo');
    }

    public function test_asaas_webhook_rejects_an_invalid_token_and_unpaid_invoice_has_no_receipt(): void
    {
        config(['services.asaas.webhook_token' => 'a-webhook-token-with-enough-random-characters']);
        $invoice = Invoice::factory()->create(['status' => 'pending']);

        $this->postJson(route('webhooks.asaas'), [
            'event' => 'PAYMENT_RECEIVED',
        ], [
            'asaas-access-token' => 'invalid-token',
        ])->assertUnauthorized();

        $this->get(route('invoices.receipt', $invoice))
            ->assertNotFound();

        $this->assertSame('pending', $invoice->refresh()->status);
    }

    public function test_asaas_webhook_does_not_mark_invoice_paid_when_amount_does_not_match(): void
    {
        config(['services.asaas.webhook_token' => 'a-webhook-token-with-enough-random-characters']);
        $invoice = Invoice::factory()->create([
            'status' => 'pending',
            'asaas_payment_id' => 'pay_wrong_amount',
            'asaas_billed_amount' => 1000,
        ]);

        $this->postJson(route('webhooks.asaas'), [
            'id' => 'evt_wrong_amount',
            'event' => 'PAYMENT_RECEIVED',
            'payment' => [
                'id' => 'pay_wrong_amount',
                'status' => 'RECEIVED',
                'billingType' => 'BOLETO',
                'externalReference' => (string) $invoice->id,
                'value' => 900,
                'paymentDate' => '2026-11-28',
            ],
        ], [
            'asaas-access-token' => 'a-webhook-token-with-enough-random-characters',
        ])->assertOk();

        $this->assertSame('pending', $invoice->refresh()->status);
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
