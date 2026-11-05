<?php

namespace Tests\Feature;

use App\Models\HouseImpact;
use App\Models\IncidentReport;
use App\Models\IncidentStatus;
use App\Models\PopulationImpact;
use App\Models\SubDistrict;
use App\Models\TypeOfEvent;
use App\Models\TypeOfIncident;
use App\Models\TypeOfSpots;
use App\Models\User;
use App\Models\Victim;
use App\Models\Village;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as DomPdfRenderer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Response;
use Mockery;
use Tests\TestCase;

class PusdalopsIncidentReportExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_the_pusdalops_export_page(): void
    {
        $this->get(route('pusdalops.incident_reports.export.index'))
            ->assertRedirect(route('login'));
    }

    public function test_pusdalop_admin_sees_dynamic_filters_and_sidebar_link(): void
    {
        $this->travelTo('2026-11-04 12:00:00');

        $user = User::factory()->create([
            'role' => 'admin_pusdalop',
        ]);
        TypeOfEvent::create(['name' => 'Bencana Alam']);
        TypeOfIncident::create([
            'event_id' => TypeOfEvent::query()->value('id'),
            'name' => 'Banjir',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->get(route('pusdalops.incident_reports.export.index'))
            ->assertSee('Ekspor Laporan Kejadian Pusdalops')
            ->assertSee('name="period"', false)
            ->assertSee('name="start_date"', false)
            ->assertSee('name="end_date"', false)
            ->assertSee('id="start-date-picker"', false)
            ->assertSee('id="end-date-picker"', false)
            ->assertSee('Pilih tanggal mulai')
            ->assertSee('Pilih tanggal akhir')
            ->assertSee('Dari tanggal')
            ->assertSee('Hingga tanggal')
            ->assertSee('01–30 September 2026')
            ->assertSee('Semua periode')
            ->assertSee('Pilih tanggal sendiri')
            ->assertSee('Bencana Alam')
            ->assertSee('Banjir')
            ->assertSee('href="'.route('pusdalops.incident_reports.export.index').'"', false);
    }

    public function test_export_only_includes_incidents_within_the_custom_date_range(): void
    {
        $user = User::factory()->create([
            'role' => 'admin_pusdalop',
        ]);
        $event = TypeOfEvent::create(['name' => 'Bencana Alam']);
        $startDateReport = $this->createIncidentReport($user, $event, '2026-11-01');
        $endDateReport = $this->createIncidentReport($user, $event, '2026-11-05');
        $this->createIncidentReport($user, $event, '2026-10-31');
        $this->createIncidentReport($user, $event, '2026-11-06');

        $pdf = Mockery::mock(DomPdfRenderer::class);
        $pdf->shouldReceive('setPaper')
            ->once()
            ->with('a4', 'landscape')
            ->andReturnSelf();
        $pdf->shouldReceive('download')
            ->once()
            ->with(Mockery::type('string'))
            ->andReturn(new Response('PDF', 200, ['Content-Type' => 'application/pdf']));

        Pdf::shouldReceive('loadView')
            ->once()
            ->withArgs(function (string $viewName, array $data) use ($startDateReport, $endDateReport): bool {
                $this->assertSame('exports.pusdalops-incident-report', $viewName);
                $this->assertSame(
                    [$endDateReport->id, $startDateReport->id],
                    $data['laporan']->modelKeys()
                );
                $this->assertSame('2026-11-01', $data['filters']['start_date']);
                $this->assertSame('2026-11-05', $data['filters']['end_date']);

                return true;
            })
            ->andReturn($pdf);

        $this->actingAs($user)
            ->post(route('pusdalops.incident_reports.export.process'), [
                'period' => 'custom',
                'start_date' => '2026-11-01',
                'end_date' => '2026-11-05',
            ])
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_export_generates_a_pdf_from_the_incident_report_view(): void
    {
        $user = User::factory()->create([
            'role' => 'admin_pusdalop',
        ]);
        $event = TypeOfEvent::create(['name' => 'Bencana Alam']);
        $this->createIncidentReport($user, $event, '2026-10-12');

        $response = $this->actingAs($user)
            ->post(route('pusdalops.incident_reports.export.process'), [
                'period' => 'all',
            ]);

        $response->assertOk()
            ->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }

    public function test_export_rejects_an_end_date_before_the_start_date(): void
    {
        $user = User::factory()->create([
            'role' => 'admin_pusdalop',
        ]);

        $this->actingAs($user)
            ->post(route('pusdalops.incident_reports.export.process'), [
                'period' => 'custom',
                'start_date' => '2026-10-12',
                'end_date' => '2026-10-11',
            ])
            ->assertSessionHasErrors('end_date');
    }

    public function test_export_requires_a_complete_date_range_for_custom_period(): void
    {
        $user = User::factory()->create([
            'role' => 'admin_pusdalop',
        ]);

        $this->actingAs($user)
            ->post(route('pusdalops.incident_reports.export.process'), [
                'period' => 'custom',
                'start_date' => '2026-10-12',
            ])
            ->assertSessionHasErrors('end_date');
    }

    public function test_export_rejects_an_invalid_start_date(): void
    {
        $user = User::factory()->create([
            'role' => 'admin_pusdalop',
        ]);

        $this->actingAs($user)
            ->post(route('pusdalops.incident_reports.export.process'), [
                'period' => 'custom',
                'start_date' => '2026-02-31',
                'end_date' => '2026-03-05',
            ])
            ->assertSessionHasErrors('start_date');
    }

    public function test_other_admin_roles_cannot_open_the_pusdalops_export_page(): void
    {
        $user = User::factory()->create([
            'role' => 'admin_praben',
        ]);

        $this->actingAs($user)
            ->get(route('pusdalops.incident_reports.export.index'))
            ->assertForbidden();
    }

    public function test_incident_list_cards_show_totals_from_saved_incident_impacts(): void
    {
        $user = User::factory()->create([
            'role' => 'admin_pusdalop',
        ]);
        $event = TypeOfEvent::create(['name' => 'Bencana Alam']);
        $report = $this->createIncidentReport($user, $event, '2026-10-12');

        PopulationImpact::create([
            'incident_reports_id' => $report->id,
            'affected_kk' => 7,
        ]);
        HouseImpact::create([
            'incident_reports_id' => $report->id,
            'light_damaged' => 1,
            'medium_damaged' => 2,
            'heavy_damaged' => 3,
        ]);
        Victim::create([
            'incident_reports_id' => $report->id,
            'wound' => 4,
            'died' => 2,
            'missing' => 3,
        ]);

        $this->actingAs($user)
            ->get(route('incident_reports.index'))
            ->assertSeeTextInOrder([
                'Total Kejadian',
                '1',
                'KK Terdampak',
                '7',
                'Rumah Rusak',
                '6',
                'Korban',
                '9',
            ]);
    }

    public function test_incident_report_can_be_opened_and_updated_from_the_incident_list(): void
    {
        $user = User::factory()->create([
            'role' => 'admin_pusdalop',
        ]);
        $event = TypeOfEvent::create(['name' => 'Bencana Alam']);
        $report = $this->createIncidentReport($user, $event, '2026-10-12');

        $this->actingAs($user)
            ->get(route('incident_reports.edit', $report->id))
            ->assertOk()
            ->assertSee(route('incident_reports.update', $report->id), false)
            ->assertSee('value="Jalan Uji"', false)
            ->assertSee('value="001"', false)
            ->assertSee('Perbarui Kejadian');

        $this->put(route('incident_reports.update', $report->id), [
            'date' => $report->date,
            'event_id' => $report->event_id,
            'incident_id' => $report->incident_id,
            'spot_id' => $report->spot_id,
            'subdistrict_id' => $report->subdistrict_id,
            'village_id' => $report->village_id,
            'hamlet' => $report->hamlet,
            'street' => 'Jalan Diperbarui',
            'rt' => $report->rt,
            'rw' => $report->rw,
            'latitude' => $report->latitude,
            'longitude' => $report->longitude,
            'desc' => $report->desc,
            'status_id' => $report->status_id,
        ])
            ->assertRedirect(route('incident_reports.show', $report->id))
            ->assertSessionHas('success', 'Data kejadian berhasil diperbarui.');

        $this->assertDatabaseHas('incident_reports', [
            'id' => $report->id,
            'street' => 'Jalan Diperbarui',
        ]);
    }

    private function createIncidentReport(User $user, TypeOfEvent $event, string $date): IncidentReport
    {
        $incident = TypeOfIncident::create([
            'event_id' => $event->id,
            'name' => 'Banjir '.$date,
            'is_active' => true,
        ]);
        $spot = TypeOfSpots::create([
            'incident_id' => $incident->id,
            'name' => 'Permukiman '.$date,
        ]);
        $subdistrict = SubDistrict::create([
            'name' => 'Kecamatan '.$date,
        ]);
        $village = Village::create([
            'subdistrict_id' => $subdistrict->id,
            'name' => 'Desa '.$date,
        ]);
        $status = IncidentStatus::create([
            'name' => 'Terverifikasi '.$date,
        ]);

        return IncidentReport::create([
            'user_id' => $user->id,
            'date' => $date,
            'event_id' => $event->id,
            'incident_id' => $incident->id,
            'spot_id' => $spot->id,
            'subdistrict_id' => $subdistrict->id,
            'village_id' => $village->id,
            'hamlet' => 'Krajan',
            'street' => 'Jalan Uji',
            'rt' => '001',
            'rw' => '002',
            'latitude' => '-8.1234567',
            'longitude' => '113.1234567',
            'desc' => 'Keterangan kejadian',
            'status_id' => $status->id,
        ]);
    }
}
