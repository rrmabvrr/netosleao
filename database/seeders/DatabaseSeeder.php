<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\MaintenanceRequest;
use App\Models\Owner;
use App\Models\Property;
use App\Models\RentalContract;
use App\Models\Tenant;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Administrador padrão do SIGA
        User::query()->firstOrCreate(
            ['email' => 'admin@siga.com.br'],
            [
                'name' => 'Administrador SIGA',
                'password' => bcrypt('password'),
            ]
        );

        // 1. Criar Proprietários
        $ownersData = [
            [
                'name' => 'Carlos Eduardo Santos',
                'email' => 'carlos.santos@email.com',
                'phone' => '(11) 98765-4321',
                'document' => '123.456.789-01',
                'address' => 'Rua Oscar Freire, 1050',
                'city' => 'São Paulo',
                'state' => 'SP',
                'zip_code' => '01426-001',
                'bank_name' => 'Itaú Unibanco',
                'bank_agency' => '3421',
                'bank_account' => '12890-5',
                'pix_key' => 'carlos.santos@email.com',
                'notes' => 'Proprietário com 3 imóveis sob administração.',
            ],
            [
                'name' => 'Mariana Silveira Prado',
                'email' => 'mariana.prado@email.com',
                'phone' => '(11) 99123-8877',
                'document' => '234.567.890-12',
                'address' => 'Av. Brigadeiro Faria Lima, 2500',
                'city' => 'São Paulo',
                'state' => 'SP',
                'zip_code' => '01452-000',
                'bank_name' => 'Banco do Brasil',
                'bank_agency' => '1890',
                'bank_account' => '45671-2',
                'pix_key' => '23456789012',
                'notes' => 'Prefere recebimento sempre no primeiro dia útil após baixa.',
            ],
            [
                'name' => 'Roberto Fernandes Castro',
                'email' => 'roberto.castro@email.com',
                'phone' => '(11) 97654-1122',
                'document' => '345.678.901-23',
                'address' => 'Rua Pamplona, 450',
                'city' => 'São Paulo',
                'state' => 'SP',
                'zip_code' => '01405-000',
                'bank_name' => 'Santander',
                'bank_agency' => '0543',
                'bank_account' => '78901-4',
                'pix_key' => '(11) 97654-1122',
                'notes' => 'Proprietário de imóveis comerciais.',
            ],
            [
                'name' => 'Helena Beatriz Albuquerque',
                'email' => 'helena.albuquerque@email.com',
                'phone' => '(11) 98111-2233',
                'document' => '456.789.012-34',
                'address' => 'Rua Bela Cintra, 890',
                'city' => 'São Paulo',
                'state' => 'SP',
                'zip_code' => '01415-000',
                'bank_name' => 'Bradesco',
                'bank_agency' => '2145',
                'bank_account' => '99812-7',
                'pix_key' => 'helena.albuquerque@email.com',
                'notes' => 'Proprietária residencial.',
            ],
        ];

        $owners = collect();
        foreach ($ownersData as $data) {
            $owners->push(Owner::create($data));
        }

        // 2. Criar Inquilinos
        $tenantsData = [
            [
                'name' => 'Lucas Moreira Lima',
                'email' => 'lucas.lima@email.com',
                'phone' => '(11) 99876-1234',
                'document' => '567.890.123-45',
                'profession' => 'Engenheiro de Software',
                'monthly_income' => 14500.00,
                'emergency_contact' => 'Renata Moreira Lima (Irmã)',
                'emergency_phone' => '(11) 98765-9988',
                'notes' => 'Inquilino exemplar, pontual.',
            ],
            [
                'name' => 'Camila Rodrigues Neves',
                'email' => 'camila.neves@email.com',
                'phone' => '(11) 98234-5678',
                'document' => '678.901.234-56',
                'profession' => 'Advogada Tributarista',
                'monthly_income' => 18000.00,
                'emergency_contact' => 'Jorge Neves (Pai)',
                'emergency_phone' => '(11) 97766-5544',
                'notes' => 'Possui 1 pet de pequeno porte.',
            ],
            [
                'name' => 'Felipe Augusto Barreto',
                'email' => 'felipe.barreto@email.com',
                'phone' => '(11) 97345-6789',
                'document' => '789.012.345-67',
                'profession' => 'Designer de Produto',
                'monthly_income' => 9200.00,
                'emergency_contact' => 'Marcos Barreto (Irmão)',
                'emergency_phone' => '(11) 96655-4433',
                'notes' => 'Contrato comercial / estúdio.',
            ],
            [
                'name' => 'Juliana Mendes Cavalcante',
                'email' => 'juliana.cavalcante@email.com',
                'phone' => '(11) 99456-7890',
                'document' => '890.123.456-78',
                'profession' => 'Médica Pediatra',
                'monthly_income' => 22000.00,
                'emergency_contact' => 'Patrícia Mendes (Mãe)',
                'emergency_phone' => '(11) 95544-3322',
                'notes' => 'Contrato residencial de 30 meses.',
            ],
        ];

        $tenants = collect();
        foreach ($tenantsData as $data) {
            $tenants->push(Tenant::create($data));
        }

        // 3. Criar Imóveis
        $propertiesData = [
            [
                'owner_id' => $owners[0]->id,
                'code' => 'IMO-001',
                'title' => 'Apartamento Alto Padrão - Jardins',
                'type' => 'apartment',
                'address' => 'Alameda Lorena',
                'number' => '1420',
                'complement' => 'Apto 81',
                'neighborhood' => 'Jardins',
                'city' => 'São Paulo',
                'state' => 'SP',
                'zip_code' => '01424-001',
                'bedrooms' => 3,
                'bathrooms' => 3,
                'parking_spaces' => 2,
                'area_sqm' => 135.00,
                'suggested_rent' => 6200.00,
                'condo_fee' => 1450.00,
                'iptu_fee' => 480.00,
                'status' => 'rented',
                'description' => 'Excelente apartamento mobiliado com varanda gourmet integrada, suíte master com closet, ar condicionado em todos os ambientes e 2 vagas demarcadas.',
            ],
            [
                'owner_id' => $owners[0]->id,
                'code' => 'IMO-002',
                'title' => 'Studio Design Moderno - Pinheiros',
                'type' => 'studio',
                'address' => 'Rua dos Pinheiros',
                'number' => '580',
                'complement' => 'Apto 42',
                'neighborhood' => 'Pinheiros',
                'city' => 'São Paulo',
                'state' => 'SP',
                'zip_code' => '05422-001',
                'bedrooms' => 1,
                'bathrooms' => 1,
                'parking_spaces' => 1,
                'area_sqm' => 42.00,
                'suggested_rent' => 3100.00,
                'condo_fee' => 620.00,
                'iptu_fee' => 140.00,
                'status' => 'rented',
                'description' => 'Studio todo planejado a 200m da estação Fradique Coutinho do metrô. Condomínio com academia completa, piscina no rooftop e coworking.',
            ],
            [
                'owner_id' => $owners[1]->id,
                'code' => 'IMO-003',
                'title' => 'Casa Térrea com Piscina - Granja Viana',
                'type' => 'house',
                'address' => 'Rua das Camélias',
                'number' => '320',
                'complement' => null,
                'neighborhood' => 'Granja Viana',
                'city' => 'Cotia',
                'state' => 'SP',
                'zip_code' => '06709-000',
                'bedrooms' => 4,
                'bathrooms' => 4,
                'parking_spaces' => 4,
                'area_sqm' => 320.00,
                'suggested_rent' => 8500.00,
                'condo_fee' => 950.00,
                'iptu_fee' => 620.00,
                'status' => 'rented',
                'description' => 'Linda casa em condomínio fechado com segurança 24h, ampla área verde, espaço gourmet, piscina privativa e lareira.',
            ],
            [
                'owner_id' => $owners[2]->id,
                'code' => 'IMO-004',
                'title' => 'Conjunto Comercial - Av. Paulista',
                'type' => 'commercial',
                'address' => 'Avenida Paulista',
                'number' => '1754',
                'complement' => 'Conjunto 121',
                'neighborhood' => 'Bela Vista',
                'city' => 'São Paulo',
                'state' => 'SP',
                'zip_code' => '01310-200',
                'bedrooms' => 0,
                'bathrooms' => 2,
                'parking_spaces' => 2,
                'area_sqm' => 88.00,
                'suggested_rent' => 5400.00,
                'condo_fee' => 1350.00,
                'iptu_fee' => 520.00,
                'status' => 'rented',
                'description' => 'Andar comercial pronto para escritório ou consultório médico, piso elevado, forro mineral, infraestrutura de rede e 2 banheiros privativos.',
            ],
            [
                'owner_id' => $owners[3]->id,
                'code' => 'IMO-005',
                'title' => 'Apartamento Aconchegante - Vila Mariana',
                'type' => 'apartment',
                'address' => 'Rua Domingos de Morais',
                'number' => '2100',
                'complement' => 'Apto 64',
                'neighborhood' => 'Vila Mariana',
                'city' => 'São Paulo',
                'state' => 'SP',
                'zip_code' => '04036-000',
                'bedrooms' => 2,
                'bathrooms' => 2,
                'parking_spaces' => 1,
                'area_sqm' => 70.00,
                'suggested_rent' => 3600.00,
                'condo_fee' => 720.00,
                'iptu_fee' => 210.00,
                'status' => 'available',
                'description' => 'Apartamento reformado com armários embutidos na cozinha e dormitórios. Localização privilegiada ao lado do Colégio Arquidiocesano e metrô Santa Cruz.',
            ],
            [
                'owner_id' => $owners[3]->id,
                'code' => 'IMO-006',
                'title' => 'Cobertura Penthouse - Moema Pássaros',
                'type' => 'apartment',
                'address' => 'Rua Canário',
                'number' => '850',
                'complement' => 'Cobertura 151',
                'neighborhood' => 'Moema',
                'city' => 'São Paulo',
                'state' => 'SP',
                'zip_code' => '04521-003',
                'bedrooms' => 3,
                'bathrooms' => 4,
                'parking_spaces' => 3,
                'area_sqm' => 210.00,
                'suggested_rent' => 12000.00,
                'condo_fee' => 2400.00,
                'iptu_fee' => 890.00,
                'status' => 'available',
                'description' => 'Cobertura única fora da rota, deck com hidromassagem aquecida, churrasqueira privativa, living com pé direito duplo e vista espetacular.',
            ],
        ];

        $properties = collect();
        foreach ($propertiesData as $data) {
            $properties->push(Property::create($data));
        }

        // 4. Criar Contratos de Locação Ativos
        // Contrato 1: Lucas no IMO-001 (Jardins)
        $contract1 = RentalContract::create([
            'contract_number' => 'CTR-2026-001',
            'property_id' => $properties[0]->id,
            'tenant_id' => $tenants[0]->id,
            'start_date' => Carbon::now()->subMonths(4)->startOfMonth()->format('Y-m-d'),
            'end_date' => Carbon::now()->addMonths(20)->endOfMonth()->format('Y-m-d'),
            'due_day' => 10,
            'rent_amount' => 6000.00,
            'condo_amount' => 1450.00,
            'iptu_amount' => 480.00,
            'admin_fee_percentage' => 10.00,
            'guarantee_type' => 'insurance',
            'guarantee_details' => 'Porto Seguro Fiança Locatícia - Apólice Nº 8823190',
            'status' => 'active',
            'notes' => 'Contrato com reajuste anual pelo IPCA.',
        ]);

        // Contrato 2: Camila no IMO-002 (Studio Pinheiros)
        $contract2 = RentalContract::create([
            'contract_number' => 'CTR-2026-002',
            'property_id' => $properties[1]->id,
            'tenant_id' => $tenants[1]->id,
            'start_date' => Carbon::now()->subMonths(3)->startOfMonth()->format('Y-m-d'),
            'end_date' => Carbon::now()->addMonths(9)->endOfMonth()->format('Y-m-d'),
            'due_day' => 5,
            'rent_amount' => 3000.00,
            'condo_amount' => 620.00,
            'iptu_amount' => 140.00,
            'admin_fee_percentage' => 8.00,
            'guarantee_type' => 'deposit',
            'guarantee_details' => 'Caução de 3 meses (R$ 9.000,00) depositado em caderneta vinculada.',
            'status' => 'active',
            'notes' => 'Contrato de 12 meses renovável.',
        ]);

        // Contrato 3: Juliana no IMO-003 (Casa Granja Viana)
        $contract3 = RentalContract::create([
            'contract_number' => 'CTR-2026-003',
            'property_id' => $properties[2]->id,
            'tenant_id' => $tenants[3]->id,
            'start_date' => Carbon::now()->subMonths(2)->startOfMonth()->format('Y-m-d'),
            'end_date' => Carbon::now()->addMonths(28)->endOfMonth()->format('Y-m-d'),
            'due_day' => 15,
            'rent_amount' => 8200.00,
            'condo_amount' => 950.00,
            'iptu_amount' => 620.00,
            'admin_fee_percentage' => 10.00,
            'guarantee_type' => 'guarantor',
            'guarantee_details' => 'Fiador: Dr. Antônio Prado Cavalcante, Imóvel Matrícula 45.120 - 1º CRI SP',
            'status' => 'active',
            'notes' => 'Permitido animais domésticos.',
        ]);

        // Contrato 4: Felipe no IMO-004 (Comercial Paulista)
        $contract4 = RentalContract::create([
            'contract_number' => 'CTR-2026-004',
            'property_id' => $properties[3]->id,
            'tenant_id' => $tenants[2]->id,
            'start_date' => Carbon::now()->subMonths(1)->startOfMonth()->format('Y-m-d'),
            'end_date' => Carbon::now()->addMonths(11)->endOfMonth()->format('Y-m-d'),
            'due_day' => 20,
            'rent_amount' => 5200.00,
            'condo_amount' => 1350.00,
            'iptu_amount' => 520.00,
            'admin_fee_percentage' => 10.00,
            'guarantee_type' => 'deposit',
            'guarantee_details' => 'Caução bancário de 3 aluguéis.',
            'status' => 'active',
            'notes' => 'Uso exclusivo para estúdio de design e tecnologia.',
        ]);

        // 5. Gerar Faturas para os Contratos
        $contracts = [$contract1, $contract2, $contract3, $contract4];
        foreach ($contracts as $contract) {
            $contract->generateInvoices(6); // Gera 6 meses
        }

        // Agora ajustar status de faturas para realismo
        // Faturas dos meses anteriores como pagas e repassadas
        $pastInvoices = Invoice::where('due_date', '<', Carbon::now()->subDays(5))->get();
        foreach ($pastInvoices as $index => $invoice) {
            if ($index % 4 === 0) {
                // Uma das faturas passadas fica em atraso (inadimplência de teste)
                $invoice->update([
                    'status' => 'overdue',
                    'late_fee' => 150.00,
                ]);
            } else {
                $invoice->markAsPaid(
                    amount: $invoice->total_amount,
                    method: 'pix',
                    date: $invoice->due_date->format('Y-m-d'),
                );
                // Marca o repasse também
                $invoice->markPayoutAsPaid(
                    date: $invoice->due_date->copy()->addDays(2)->format('Y-m-d')
                );
            }
        }

        // Faturas deste mês atual: algumas pagas, outras pendentes
        $currentMonthInvoices = Invoice::whereBetween('due_date', [
            Carbon::now()->startOfMonth(),
            Carbon::now()->endOfMonth(),
        ])->get();

        foreach ($currentMonthInvoices as $index => $invoice) {
            if ($index === 0) {
                $invoice->markAsPaid(
                    amount: $invoice->total_amount,
                    method: 'bank_slip',
                    date: Carbon::now()->subDays(2)->format('Y-m-d'),
                );
                // Repasse pendente de envio
                $invoice->update(['owner_payout_status' => 'pending']);
            }
        }

        // 6. Criar Solicitações de Manutenção e Vistorias
        MaintenanceRequest::create([
            'property_id' => $properties[0]->id,
            'rental_contract_id' => $contract1->id,
            'title' => 'Vistoria Inicial de Entrada',
            'type' => 'inspection_entry',
            'description' => 'Realizada vistoria completa com 45 fotos em anexo. Imóvel entregue com pintura nova, piso com sinteco recém-aplicado e todos eletros testados.',
            'estimated_cost' => 0.00,
            'actual_cost' => 0.00,
            'paid_by' => 'agency',
            'status' => 'completed',
            'scheduled_date' => Carbon::now()->subMonths(4)->format('Y-m-d'),
            'completed_date' => Carbon::now()->subMonths(4)->format('Y-m-d'),
        ]);

        MaintenanceRequest::create([
            'property_id' => $properties[1]->id,
            'rental_contract_id' => $contract2->id,
            'title' => 'Reparo no registro do chuveiro',
            'type' => 'repair',
            'description' => 'Inquilina reportou pequeno gotejamento no registro de água quente. Encanador realizou troca do reparo cerâmico.',
            'estimated_cost' => 220.00,
            'actual_cost' => 195.00,
            'paid_by' => 'owner',
            'status' => 'completed',
            'scheduled_date' => Carbon::now()->subDays(10)->format('Y-m-d'),
            'completed_date' => Carbon::now()->subDays(9)->format('Y-m-d'),
        ]);

        MaintenanceRequest::create([
            'property_id' => $properties[2]->id,
            'rental_contract_id' => $contract3->id,
            'title' => 'Manutenção preventiva na bomba da piscina',
            'type' => 'routine',
            'description' => 'Limpeza de filtro, teste de vazão e troca preventiva do rotor da bomba d’água da piscina.',
            'estimated_cost' => 450.00,
            'actual_cost' => null,
            'paid_by' => 'owner',
            'status' => 'in_progress',
            'scheduled_date' => Carbon::now()->addDays(3)->format('Y-m-d'),
        ]);

        MaintenanceRequest::create([
            'property_id' => $properties[4]->id, // Imóvel disponível
            'rental_contract_id' => null,
            'title' => 'Revisão elétrica e troca de lâmpadas para LED',
            'type' => 'repair',
            'description' => 'Preparação do imóvel disponível para novas visitas: instalação de spots LED e revisão do quadro de disjuntores.',
            'estimated_cost' => 380.00,
            'actual_cost' => null,
            'paid_by' => 'owner',
            'status' => 'open',
            'scheduled_date' => Carbon::now()->addDays(5)->format('Y-m-d'),
        ]);
    }
}
