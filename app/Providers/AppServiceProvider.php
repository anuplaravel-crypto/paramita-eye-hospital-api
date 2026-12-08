<?php

namespace App\Providers;

use App\Repositories\Contracts\AppointmentRepository;
use App\Repositories\Contracts\ComplaintRepository;
use App\Repositories\Contracts\DiagnosisRepository;
use App\Repositories\Contracts\DosageRepository;
use App\Repositories\Contracts\InvestigationReceiptRepository;
use App\Repositories\Contracts\InvestigationRepository;
use App\Repositories\Contracts\MedicineRepository;
use App\Repositories\Contracts\PatientRepository;
use App\Repositories\Contracts\PrescriptionInstructionOptionRepository;
use App\Repositories\Contracts\PrintHeaderSettingRepository;
use App\Repositories\Contracts\RoleRepository;
use App\Repositories\Contracts\TechnicianCommissionRateRepository;
use App\Repositories\Contracts\TechnicianCommissionRepository;
use App\Repositories\Contracts\UserAuthRepository;
use App\Repositories\Contracts\UserRepository;
use App\Repositories\Contracts\VisualAcuityOptionRepository;
use App\Repositories\EloquentAppointmentRepository;
use App\Repositories\EloquentComplaintRepository;
use App\Repositories\EloquentDiagnosisRepository;
use App\Repositories\EloquentDosageRepository;
use App\Repositories\EloquentInvestigationReceiptRepository;
use App\Repositories\EloquentInvestigationRepository;
use App\Repositories\EloquentMedicineRepository;
use App\Repositories\EloquentPatientRepository;
use App\Repositories\EloquentPrescriptionInstructionOptionRepository;
use App\Repositories\EloquentPrintHeaderSettingRepository;
use App\Repositories\EloquentRoleRepository;
use App\Repositories\EloquentTechnicianCommissionRateRepository;
use App\Repositories\EloquentTechnicianCommissionRepository;
use App\Repositories\EloquentUserAuthRepository;
use App\Repositories\EloquentUserRepository;
use App\Repositories\EloquentVisualAcuityOptionRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(InvestigationReceiptRepository::class, EloquentInvestigationReceiptRepository::class);
        $this->app->bind(InvestigationRepository::class, EloquentInvestigationRepository::class);
        $this->app->bind(DiagnosisRepository::class, EloquentDiagnosisRepository::class);
        $this->app->bind(DosageRepository::class, EloquentDosageRepository::class);
        $this->app->bind(MedicineRepository::class, EloquentMedicineRepository::class);
        $this->app->bind(PrescriptionInstructionOptionRepository::class, EloquentPrescriptionInstructionOptionRepository::class);
        $this->app->bind(PrintHeaderSettingRepository::class, EloquentPrintHeaderSettingRepository::class);
        $this->app->bind(AppointmentRepository::class, EloquentAppointmentRepository::class);
        $this->app->bind(PatientRepository::class, EloquentPatientRepository::class);
        $this->app->bind(ComplaintRepository::class, EloquentComplaintRepository::class);
        $this->app->bind(RoleRepository::class, EloquentRoleRepository::class);
        $this->app->bind(UserAuthRepository::class, EloquentUserAuthRepository::class);
        $this->app->bind(UserRepository::class, EloquentUserRepository::class);
        $this->app->bind(TechnicianCommissionRateRepository::class, EloquentTechnicianCommissionRateRepository::class);
        $this->app->bind(TechnicianCommissionRepository::class, EloquentTechnicianCommissionRepository::class);
        $this->app->bind(VisualAcuityOptionRepository::class, EloquentVisualAcuityOptionRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
