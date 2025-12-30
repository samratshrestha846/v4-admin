<?php

namespace App\Providers;

use App\Repositories\AssetUsageReport\AssetUsageReportInterface;
use App\Repositories\AssetUsageReport\AssetUsageReportRepository;
use App\Repositories\CarbonCredit\CarbonCreditInterface;
use App\Repositories\CarbonCredit\CarbonCreditRepository;
use App\Repositories\CeresTag\CeresTagAlertRepository;
use App\Repositories\CeresTag\CeresTagAlertRepositoryInterface;
use App\Repositories\CeresTag\CeresTagObservationRepository;
use App\Repositories\CeresTag\CeresTagObservationRepositoryInterface;
use App\Repositories\CeresTag\CeresTagPFIDailySummaryRepository;
use App\Repositories\CeresTag\CeresTagPFIDailySummaryRepositoryInterface;
use App\Repositories\CeresTag\CeresTagRepository;
use App\Repositories\CeresTag\CeresTagRepositoryInterface;
use App\Repositories\ConfigurationSet\ConfigurationSetInterface;
use App\Repositories\ConfigurationSet\ConfigurationSetRepository;
use App\Repositories\Customer\CustomerInterface;
use App\Repositories\Customer\CustomerRepository;
use App\Repositories\CustomerProperty\CustomerPropertyRepository;
use App\Repositories\CustomerProperty\CustomerPropertyRepositoryInterface;
use App\Repositories\CustomerSubscription\CustomerSubscriptionInterface;
use App\Repositories\CustomerSubscription\CustomerSubscriptionRepository;
use App\Repositories\EmailLog\EmailLogRepository;
use App\Repositories\EmailLog\EmailLogRepositoryInterface;
use App\Repositories\HealthCheck\HealthCheckInterface;
use App\Repositories\HealthCheck\HealthCheckRepository;
use App\Repositories\LabReport\LabReportInterface;
use App\Repositories\LabReport\LabReportRepository;
use App\Repositories\LabSample\LabSampleInterface;
use App\Repositories\LabSample\LabSampleRepository;
use App\Repositories\LabSampleType\LabSampleTypeInterface;
use App\Repositories\LabSampleType\LabSampleTypeRepository;
use App\Repositories\LabTestParam\LabTestParamInterface;
use App\Repositories\LabTestParam\LabTestParamRepository;
use App\Repositories\LabTestResult\LabTestResultInterface;
use App\Repositories\LabTestResult\LabTestResultRepository;
use App\Repositories\Livestock\LivestockRepository;
use App\Repositories\Livestock\LivestockRepositoryInterface;
use App\Repositories\Log\LogRepository;
use App\Repositories\Log\LogRepositoryInterface;
use App\Repositories\MapLayer\MapLayerRepository;
use App\Repositories\MapLayer\MapLayerRepositoryInterface;
use App\Repositories\News\NewsInterface;
use App\Repositories\News\NewsRepository;
use App\Repositories\NotificationSetting\NotificationSettingRepository;
use App\Repositories\NotificationSetting\NotificationSettingRepositoryInterface;
use App\Repositories\NutrientCalculator\NutrientCalculatorInterface;
use App\Repositories\NutrientCalculator\NutrientCalculatorRepository;
use App\Repositories\Optiweigh\OptiweighInterface;
use App\Repositories\Optiweigh\OptiweighRepository;
use App\Repositories\Payment\PaymentRepository;
use App\Repositories\Payment\PaymentRepositoryInterface;
use App\Repositories\Rainfall\RainfallRepository;
use App\Repositories\Rainfall\RainfallRepositoryInterface;
use App\Repositories\Referrer\ReferrerContractRepository;
use App\Repositories\Referrer\ReferrerContractRepositoryInterface;
use App\Repositories\Referrer\ReferrerRepository;
use App\Repositories\Referrer\ReferrerRepositoryInterface;
use App\Repositories\Reports\FeedAnalysis\FeedAnalysisInterface;
use App\Repositories\Reports\FeedAnalysis\FeedAnalysisRepository;
use App\Repositories\Reports\UhubReport\UhubReportInterface;
use App\Repositories\Reports\UhubReport\UhubReportRepository;
use App\Repositories\Sale\SaleRepository;
use App\Repositories\Sale\SaleRepositoryInterface;
use App\Repositories\ServiceLog\ServiceLogRepository;
use App\Repositories\ServiceLog\ServiceLogRepositoryInterface;
use App\Repositories\Supplement\SupplementNutrientRepository;
use App\Repositories\Supplement\SupplementNutrientRepositoryInterface;
use App\Repositories\Supplement\SupplementRepository;
use App\Repositories\Supplement\SupplementRepositoryInterface;
use App\Repositories\Tag\TagInterface;
use App\Repositories\Tag\TagRepository;
use App\Repositories\TankSetting\TankSettingInterface;
use App\Repositories\TankSetting\TankSettingRepository;
use App\Repositories\TransportEmission\TransportEmissionInterface;
use App\Repositories\TransportEmission\TransportEmissionRepository;
use App\Repositories\TransportEmissionTracker\TransportEmissionTrackerInterface;
use App\Repositories\TransportEmissionTracker\TransportEmissionTrackerRepository;
use App\Repositories\UserPreference\UserPreferenceInterface;
use App\Repositories\UserPreference\UserPreferenceRepository;
use App\Repositories\WaterPressure\WaterPressureInterface;
use App\Repositories\WaterPressure\WaterPressureRepository;
use Illuminate\Support\ServiceProvider;
use Modules\Customer\Repositories\CreditAccount\CreditAccountRepository;
use Modules\Customer\Repositories\CreditAccount\CreditAccountRepositoryInterface;
use Modules\Horticulture\Repositories\BlockCrop\BlockCropRepository;
use Modules\Horticulture\Repositories\BlockCrop\BlockCropRepositoryInterface;
use Modules\Horticulture\Repositories\CropLifeCycle\CropLifeCycleRepository;
use Modules\Horticulture\Repositories\CropLifeCycle\CropLifeCycleRepositoryInterface;
use Modules\Horticulture\Repositories\Fertilizer\FertilizerRepository;
use Modules\Horticulture\Repositories\Fertilizer\FertilizerRepositoryInterface;
use Modules\Site\Repositories\Site\SiteGeoLocation\SiteGeoPointRepository;
use Modules\Site\Repositories\Site\SiteGeoLocation\SiteGeoPointRepositoryInterface;
use Modules\Site\Repositories\Site\SiteLocation\SiteLocationRepository;
use Modules\Site\Repositories\Site\SiteLocation\SiteLocationRepositoryInterface;
use Modules\Site\Repositories\Site\SiteSupplementRepository;
use Modules\Site\Repositories\Site\SiteSupplementRepositoryInterface;
use Modules\Site\Repositories\Site\UBotSite\UBotSiteRepository;
use Modules\Site\Repositories\Site\UBotSite\UBotSiteRepositoryInterface;
use Modules\Site\Repositories\Site\UDoseSiteRepository;
use Modules\Site\Repositories\Site\UDoseSiteRepositoryInterface;
use Modules\Site\Repositories\Site\V1\SiteInterface;
use Modules\Site\Repositories\Site\V1\SiteRepository;
use Modules\Site\Repositories\SiteActivity\SiteActivityInterface;
use Modules\Site\Repositories\SiteActivity\SiteActivityRepository;
use Modules\Site\Repositories\SiteFollowUp\SiteFollowUpRepository;
use Modules\Site\Repositories\SiteFollowUp\SiteFollowUpRepositoryInterface;
use Modules\Site\Repositories\SitePrimeSchedules\SitePrimeScheduleRepository;
use Modules\Site\Repositories\SitePrimeSchedules\SitePrimeScheduleRepositoryInterface;
use Modules\Site\Repositories\UBotRecordHour\UBotRecordHourRepository;
use Modules\Site\Repositories\UBotRecordHour\UBotRecordHourRepositoryInterface;
use Modules\Site\Repositories\Udose\SiteHealth\SiteHealthRepository;
use Modules\Site\Repositories\Udose\SiteHealth\SiteHealthRepositoryInterface;
use Modules\Site\Repositories\Udose\UdoseInterface;
use Modules\Site\Repositories\Udose\UDoseRecord\UDoseRecordAlarmRepository;
use Modules\Site\Repositories\Udose\UDoseRecord\UDoseRecordAlarmRepositoryInterface;
use Modules\Site\Repositories\Udose\UDoseRecord\UDoseRecordFourHourRepository;
use Modules\Site\Repositories\Udose\UDoseRecord\UDoseRecordFourHourRepositoryInterface;
use Modules\Site\Repositories\Udose\UDoseRecord\UDoseRecordHourRepository;
use Modules\Site\Repositories\Udose\UDoseRecord\UDoseRecordHourRepositoryInterface;
use Modules\Site\Repositories\Udose\UDoseRecord\UDoseRecordSettingRepository;
use Modules\Site\Repositories\Udose\UDoseRecord\UDoseRecordSettingRepositoryInterface;
use Modules\Site\Repositories\Udose\UDoseRecord\UDoseTwentyFourHourlyRepository;
use Modules\Site\Repositories\Udose\UDoseRecord\UDoseTwentyFourHourlyRepositoryInterface;
use Modules\Site\Repositories\Udose\UdoseRepository;
use Modules\Site\Repositories\Udose\V2\UdoseInterface as UdoseV2Interface;
use Modules\Site\Repositories\Udose\V2\UdoseRepository as UdoseV2Repository;
use Modules\Site\Repositories\UdoseFeedAnalysis\UdoseFeedAnalysisInterface;
use Modules\Site\Repositories\UdoseFeedAnalysis\UdoseFeedAnalysisRepository;
use Modules\Site\Repositories\UdoseMini\UdoseMiniInterface;
use Modules\Site\Repositories\UdoseMini\UdoseMiniRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(SiteInterface::class, SiteRepository::class);
        $this->app->bind(FeedAnalysisInterface::class, FeedAnalysisRepository::class);
        $this->app->bind(UdoseInterface::class, UdoseRepository::class);
        $this->app->bind(TankSettingInterface::class, TankSettingRepository::class);
        $this->app->bind(CustomerInterface::class, CustomerRepository::class);
        $this->app->bind(CustomerPropertyRepositoryInterface::class, CustomerPropertyRepository::class);
        $this->app->bind(SiteActivityInterface::class, SiteActivityRepository::class);
        $this->app->bind(UdoseMiniInterface::class, UdoseMiniRepository::class);
        $this->app->bind(NutrientCalculatorInterface::class, NutrientCalculatorRepository::class);
        $this->app->bind(LabSampleTypeInterface::class, LabSampleTypeRepository::class);
        $this->app->bind(LabTestParamInterface::class, LabTestParamRepository::class);
        $this->app->bind(LabTestResultInterface::class, LabTestResultRepository::class);
        $this->app->bind(HealthCheckInterface::class, HealthCheckRepository::class);
        $this->app->bind(WaterPressureInterface::class, WaterPressureRepository::class);
        $this->app->bind(UhubReportInterface::class, UhubReportRepository::class);
        $this->app->bind(UserPreferenceInterface::class, UserPreferenceRepository::class);
        $this->app->bind(CarbonCreditInterface::class, CarbonCreditRepository::class);
        $this->app->bind(TransportEmissionInterface::class, TransportEmissionRepository::class);
        $this->app->bind(TransportEmissionTrackerInterface::class, TransportEmissionTrackerRepository::class);
        $this->app->bind(CustomerSubscriptionInterface::class, CustomerSubscriptionRepository::class);
        $this->app->bind(UdoseFeedAnalysisInterface::class, UdoseFeedAnalysisRepository::class);
        $this->app->bind(NewsInterface::class, NewsRepository::class);
        $this->app->bind(ConfigurationSetInterface::class, ConfigurationSetRepository::class);
        $this->app->bind(TagInterface::class, TagRepository::class);
        $this->app->bind(OptiweighInterface::class, OptiweighRepository::class);
        $this->app->bind(SaleRepositoryInterface::class, SaleRepository::class);
        $this->app->bind(PaymentRepositoryInterface::class, PaymentRepository::class);
        $this->app->bind(LogRepositoryInterface::class, LogRepository::class);
        $this->app->bind(NotificationSettingRepositoryInterface::class, NotificationSettingRepository::class);
        $this->app->bind(CreditAccountRepositoryInterface::class, CreditAccountRepository::class);

        /**
         * API Version 2
         */
        $this->app->bind(UdoseV2Interface::class, UdoseV2Repository::class);
        $this->app->bind(LabSampleInterface::class, LabSampleRepository::class);
        $this->app->bind(SiteLocationRepositoryInterface::class, SiteLocationRepository::class);

        /**
         * Referrer Repositories
         */
        $this->app->bind(ReferrerRepositoryInterface::class, ReferrerRepository::class);
        $this->app->bind(ReferrerContractRepositoryInterface::class, ReferrerContractRepository::class);

        /**
         * Site Repositories
         */
        $this->app->bind(UDoseSiteRepositoryInterface::class, UDoseSiteRepository::class);
        $this->app->bind(UBotSiteRepositoryInterface::class, UBotSiteRepository::class);
        $this->app->bind(UBotRecordHourRepositoryInterface::class, UBotRecordHourRepository::class);
        $this->app->bind(RainfallRepositoryInterface::class, RainfallRepository::class);
        $this->app->bind(UBotRecordHourRepositoryInterface::class, UBotRecordHourRepository::class);

        /**
         * Site Geolocation
         */
        $this->app->bind(UDoseRecordFourHourRepositoryInterface::class, UDoseRecordFourHourRepository::class);
        $this->app->bind(UDoseRecordSettingRepositoryInterface::class, UDoseRecordSettingRepository::class);
        $this->app->bind(UDoseRecordHourRepositoryInterface::class, UDoseRecordHourRepository::class);
        $this->app->bind(SiteHealthRepositoryInterface::class, SiteHealthRepository::class);
        $this->app->bind(UDoseTwentyFourHourlyRepositoryInterface::class, UDoseTwentyFourHourlyRepository::class);
        $this->app->bind(SiteGeoPointRepositoryInterface::class, SiteGeoPointRepository::class);

        /** Map Layer */
        $this->app->bind(MapLayerRepositoryInterface::class, MapLayerRepository::class);

        $this->app->bind(SupplementRepositoryInterface::class, SupplementRepository::class);
        $this->app->bind(SupplementNutrientRepositoryInterface::class, SupplementNutrientRepository::class);
        /** UDose Record Alarm */
        $this->app->bind(UDoseRecordAlarmRepositoryInterface::class, UDoseRecordAlarmRepository::class);

        /** Ceres Tag Repositories */
        $this->app->bind(CeresTagAlertRepositoryInterface::class, CeresTagAlertRepository::class);
        $this->app->bind(CeresTagObservationRepositoryInterface::class, CeresTagObservationRepository::class);
        $this->app->bind(CeresTagRepositoryInterface::class, CeresTagRepository::class);
        $this->app->bind(CeresTagPFIDailySummaryRepositoryInterface::class, CeresTagPFIDailySummaryRepository::class);

        /** Lab Module */
        $this->app->bind(LabReportInterface::class, LabReportRepository::class);

        $this->app->bind(AssetUsageReportInterface::class, AssetUsageReportRepository::class);

        $this->app->bind(SiteFollowUpRepositoryInterface::class, SiteFollowUpRepository::class);
        $this->app->bind(ServiceLogRepositoryInterface::class, ServiceLogRepository::class);

        $this->app->bind(BlockCropRepositoryInterface::class, BlockCropRepository::class);

        $this->app->bind(CropLifeCycleRepositoryInterface::class, CropLifeCycleRepository::class);
        $this->app->bind(FertilizerRepositoryInterface::class, FertilizerRepository::class);
        $this->app->bind(AssetUsageReportInterface::class, AssetUsageReportRepository::class);
        $this->app->bind(LivestockRepositoryInterface::class, LivestockRepository::class);
        $this->app->bind(EmailLogRepositoryInterface::class, EmailLogRepository::class);

        $this->app->bind(SiteSupplementRepositoryInterface::class, SiteSupplementRepository::class);
        $this->app->bind(SitePrimeScheduleRepositoryInterface::class, SitePrimeScheduleRepository::class);
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot() {}
}
