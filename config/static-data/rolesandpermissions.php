<?php

use App\Constants\PermissionConstants;
use App\Constants\RoleConstants;

return [
    // List of Roles
    'roles' => [
        ['name' => RoleConstants::ROLE_SUPER_ADMIN],
        ['name' => RoleConstants::ROLE_ADMIN],
        ['name' => RoleConstants::ROLE_MANAGER],
        ['name' => RoleConstants::ROLE_CUSTOMER],
        ['name' => RoleConstants::ROLE_STATION_MANAGER],
        ['name' => RoleConstants::ROLE_REFERRER],
    ],

    // List of Permissions
    'permissions' => [
        'device' => [
            // uDose Permissions
            ['name' => PermissionConstants::PERMISSION_ACCESS_UDOSE, 'label' => 'Access UDose', 'feature' => 'UDose'],
            ['name' => PermissionConstants::PERMISSION_CREATE_UDOSE, 'label' => 'Create UDose', 'feature' => 'UDose'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_UDOSE, 'label' => 'Update UDose', 'feature' => 'UDose'],
            ['name' => PermissionConstants::PERMISSION_READ_UDOSE, 'label' => 'Read UDose', 'feature' => 'UDose'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_UDOSE_SETTING, 'label' => 'Update UDose Setting', 'feature' => 'UDose'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_SITE_ANIMAL_DEMOGRAPHICS, 'label' => 'Update Site Animal Demography', 'feature' => 'UDose'],

            // uDose Mini Permissions
            ['name' => PermissionConstants::PERMISSION_ACCESS_UDOSE_MINI, 'label' => 'Access UDose Mini', 'feature' => 'UDose Mini'],
            ['name' => PermissionConstants::PERMISSION_CREATE_UDOSE_MINI, 'label' => 'Create UDose Mini', 'feature' => 'UDose Mini'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_UDOSE_MINI, 'label' => 'Update UDose Mini', 'feature' => 'UDose Mini'],
            ['name' => PermissionConstants::PERMISSION_READ_UDOSE_MINI, 'label' => 'Read UDose Mini', 'feature' => 'UDose Mini'],

            // Device Permissions
            ['name' => PermissionConstants::PERMISSION_ACCESS_DEVICE, 'label' => 'Access Device', 'feature' => 'Device'],
            ['name' => PermissionConstants::PERMISSION_CREATE_DEVICE, 'label' => 'Create Device', 'feature' => 'Device'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_DEVICE, 'label' => 'Update Device', 'feature' => 'Device'],
            ['name' => PermissionConstants::PERMISSION_READ_DEVICE, 'label' => 'Read Device', 'feature' => 'Device'],
            ['name' => PermissionConstants::PERMISSION_EXPORT_DEVICE, 'label' => 'Export Device', 'feature' => 'Device'],

            // Water Pressure
            [
                'name' => PermissionConstants::PERMISSION_ACCESS_WATER_PRESSURE,
                'label' => 'Access Water Pressure',
                'feature' => 'Water Pressure',
            ],
            ['name' => PermissionConstants::PERMISSION_READ_WATER_PRESSURE, 'label' => 'Read Water Pressure', 'feature' => 'Water Pressure'],
            ['name' => PermissionConstants::PERMISSION_CREATE_WATER_PRESSURE, 'label' => 'Create Water Pressure', 'feature' => 'Water Pressure'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_WATER_PRESSURE, 'label' => 'Update Water Pressure', 'feature' => 'Water Pressure'],

            // UBot Permissions
            ['name' => PermissionConstants::PERMISSION_ACCESS_UBOT, 'label' => 'Access UBot', 'feature' => 'UBot'],
            ['name' => PermissionConstants::PERMISSION_READ_UBOT, 'label' => 'Read UBot', 'feature' => 'UBot'],
            ['name' => PermissionConstants::PERMISSION_CREATE_UBOT, 'label' => 'Create UBot', 'feature' => 'UBot'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_UBOT, 'label' => 'Update UBot', 'feature' => 'UBot'],

        ],
        'auth' => [
            // User Permissions
            ['name' => PermissionConstants::PERMISSION_CREATE_USER, 'label' => 'Create User', 'feature' => 'User'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_USER, 'label' => 'Update User', 'feature' => 'User'],
            ['name' => PermissionConstants::PERMISSION_READ_USER, 'label' => 'Read User', 'feature' => 'User'],
            ['name' => PermissionConstants::PERMISSION_ACCESS_USER, 'label' => 'Access User', 'feature' => 'User'],
            ['name' => PermissionConstants::PERMISSION_DEACTIVATE_USER, 'label' => 'Activate/Deactivate User', 'feature' => 'User'],
            ['name' => PermissionConstants::PERMISSION_RESET_USER_PASSWORD, 'label' => 'Reset User Password', 'feature' => 'User'],

            // Explicit Permission
            [
                'name' => PermissionConstants::PERMISSION_READ_EXPLICIT_PERMISSION,
                'label' => 'Read Explicit Permissions',
                'feature' => 'Explicit Permission',
            ],
            [
                'name' => PermissionConstants::PERMISSION_CREATE_EXPLICIT_PERMISSION,
                'label' => 'Create Explicit Permissions',
                'feature' => 'Explicit Permission',
            ],

            // Role
            ['name' => PermissionConstants::PERMISSION_ACCESS_ROLE, 'label' => 'Access Role', 'feature' => 'Role'],
            ['name' => PermissionConstants::PERMISSION_READ_ROLE, 'label' => 'Read Role', 'feature' => 'Role'],
            ['name' => PermissionConstants::PERMISSION_CREATE_ROLE, 'label' => 'Read Role', 'feature' => 'Role'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_ROLE, 'label' => 'Update Role', 'feature' => 'Role'],
            ['name' => PermissionConstants::PERMISSION_DELETE_ROLE, 'label' => 'Delete Role', 'feature' => 'Role'],
            ['name' => PermissionConstants::PERMISSION_READ_ROLE_PERMISSION, 'label' => 'Read Role Permissions', 'feature' => 'Role'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_ROLE_PERMISSION, 'label' => 'Update Role Permissions', 'feature' => 'Role'],
        ],
        'customer' => [
            // Customer Permissions
            ['name' => PermissionConstants::PERMISSION_ACCESS_CUSTOMER, 'label' => 'Access Customer', 'feature' => 'Customer'],
            ['name' => PermissionConstants::PERMISSION_CREATE_CUSTOMER, 'label' => 'Create Customer', 'feature' => 'Customer'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_CUSTOMER, 'label' => 'Update Customer', 'feature' => 'Customer'],
            ['name' => PermissionConstants::PERMISSION_READ_CUSTOMER, 'label' => 'Read Customer', 'feature' => 'Customer'],

            // Customer Property Permissions
            ['name' => PermissionConstants::PERMISSION_ACCESS_CUSTOMER_PROPERTY, 'label' => 'Access Customer Property', 'feature' => 'Customer Property'],
            ['name' => PermissionConstants::PERMISSION_CREATE_CUSTOMER_PROPERTY, 'label' => 'Create Customer Property', 'feature' => 'Customer Property'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_CUSTOMER_PROPERTY, 'label' => 'Update Customer Property', 'feature' => 'Customer Property'],
            ['name' => PermissionConstants::PERMISSION_READ_CUSTOMER_PROPERTY, 'label' => 'Read Customer Property', 'feature' => 'Customer Property'],

            // Customer Subscription
            [
                'name' => PermissionConstants::PERMISSION_CREATE_CUSTOMER_SUBSCRIPTION,
                'label' => 'Create Customer Subscription',
                'feature' => 'Customer',
            ],
            [
                'name' => PermissionConstants::PERMISSION_UPDATE_CUSTOMER_SUBSCRIPTION,
                'label' => 'Update Customer Subscription',
                'feature' => 'Customer',
            ],

            // Referrer Permissions
            ['name' => PermissionConstants::PERMISSION_ACCESS_REFERRER, 'label' => 'Access Referrer', 'feature' => 'Referrer'],
            ['name' => PermissionConstants::PERMISSION_READ_REFERRER, 'label' => 'Read Referrer', 'feature' => 'Referrer'],
            ['name' => PermissionConstants::PERMISSION_CREATE_REFERRER, 'label' => 'Create Referrer', 'feature' => 'Referrer'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_REFERRER, 'label' => 'Update Referrer', 'feature' => 'Referrer'],
            ['name' => PermissionConstants::PERMISSION_DELETE_REFERRER, 'label' => 'Delete Referrer', 'feature' => 'Referrer'],

            // Send Customer Register
            ['name' => PermissionConstants::PERMISSION_SEND_CUSTOM_REGISTER, 'label' => 'Send Custom Register', 'feature' => 'Customer'],

            // Permission for cerestag
            ['name' => PermissionConstants::PERMISSION_ACCESS_CERES_TAG, 'label' => 'Access Ceres Tag', 'feature' => 'Ceres Tag'],
            ['name' => PermissionConstants::PERMISSION_FETCH_CERES_TAG, 'label' => 'Fetch Ceres Tag', 'feature' => 'Ceres Tag'],
            ['name' => PermissionConstants::PERMISSION_CREATE_CERES_TAG, 'label' => 'Create Ceres Tag', 'feature' => 'Ceres Tag'],
            ['name' => PermissionConstants::PERMISSION_READ_CERES_TAG, 'label' => 'Read Ceres Tag', 'feature' => 'Ceres Tag'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_CERES_TAG, 'label' => 'Update Ceres Tag', 'feature' => 'Ceres Tag'],
            [
                'name' => PermissionConstants::PERMISSION_UPDATE_CERES_TAG_ANIMAL_UPDATE,
                'label' => 'Update Ceres Tag animal update',
                'feature' => 'Ceres Tag',
            ],
            [
                'name' => PermissionConstants::PERMISSION_UPDATE_CERES_TAG_ALERT_NOTIFICATION_SETTING,
                'label' => 'Update Ceres Tag alert notification setting',
                'feature' => 'Ceres Tag',
            ],

            [
                'name' => PermissionConstants::PERMISSION_ACCESS_CERESTAG_LINKED_PROPERTY,
                'label' => 'Access Ceres Tag Linked Property',
                'feature' => 'Ceres Tag'],
            [
                'name' => PermissionConstants::PERMISSION_CREATE_CERESTAG_LINKED_PROPERTY,
                'label' => 'Read Ceres Tag Linked Property',
                'feature' => 'Ceres Tag'],
            [
                'name' => PermissionConstants::PERMISSION_DELETE_CERESTAG_LINKED_PROPERTY,
                'label' => 'Delete Ceres Tag Linked Property',
                'feature' => 'Ceres Tag',
            ],

        ],
        'lab' => [
            // Lab Sample
            ['name' => PermissionConstants::PERMISSION_ACCESS_LAB_SAMPLE, 'label' => 'Access Lab Sample', 'feature' => 'Lab Sample'],
            ['name' => PermissionConstants::PERMISSION_READ_LAB_SAMPLE, 'label' => 'Read Lab Sample', 'feature' => 'Lab Sample'],
            ['name' => PermissionConstants::PERMISSION_CREATE_LAB_SAMPLE, 'label' => 'Create Lab Sample', 'feature' => 'Lab Sample'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_LAB_SAMPLE, 'label' => 'Update Lab Sample', 'feature' => 'Lab Sample'],

            // Lab Sample Result
            ['name' => PermissionConstants::PERMISSION_CREATE_LAB_TEST_RESULT, 'label' => 'Access Lab Test Result', 'feature' => 'Lab Test Result'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_LAB_TEST_RESULT, 'label' => 'Update Lab Test Result', 'feature' => 'Lab Test Result'],
            ['name' => PermissionConstants::PERMISSION_READ_LAB_TEST_RESULT, 'label' => 'Read Lab Test Result', 'feature' => 'Lab Test Result'],

            ['name' => PermissionConstants::PERMISSION_READ_LAB_SAMPLE_TYPE, 'label' => 'Read Lab Sample Type', 'feature' => 'Lab Sample Type'],
            ['name' => PermissionConstants::PERMISSION_READ_LAB_TEST_PARAM, 'label' => 'Read Lab Test Param', 'feature' => 'Lab Test Param'],

            // Published Lab Report Permissions
            [
                'name' => PermissionConstants::PERMISSION_ACCESS_PUBLISHED_LAB_REPORT,
                'label' => 'Access Published Lab Report', 'feature' => 'Lab Report',
            ],
            [
                'name' => PermissionConstants::PERMISSION_READ_PUBLISHED_LAB_REPORT,
                'label' => 'Read Published Lab Report',
                'feature' => 'Lab Report',
            ],

            // Lab Report Permissions
            ['name' => PermissionConstants::PERMISSION_ACCESS_LAB_REPORT, 'label' => 'Access Lab Report', 'feature' => 'Lab Report'],
            ['name' => PermissionConstants::PERMISSION_CREATE_LAB_REPORT, 'label' => 'Create Lab Report', 'feature' => 'Lab Report'],
            ['name' => PermissionConstants::PERMISSION_READ_LAB_REPORT, 'label' => 'Read Lab Report', 'feature' => 'Lab Report'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_LAB_REPORT, 'label' => 'Update Lab Report', 'feature' => 'Lab Report'],
        ],
        'log' => [
            // Log Permission
            ['name' => PermissionConstants::PERMISSION_ACCESS_LOG, 'label' => 'Access Log', 'feature' => 'Log'],
            ['name' => PermissionConstants::PERMISSION_READ_LOG, 'label' => 'Read Log', 'feature' => 'Log'],
            ['name' => PermissionConstants::PERMISSION_CREATE_LOG, 'label' => 'Create Log', 'feature' => 'Log'],

            // Health Checks Permissions
            ['name' => PermissionConstants::PERMISSION_ACCESS_HEALTH_CHECK, 'label' => 'Access Health Check', 'feature' => 'Health Check'],
            ['name' => PermissionConstants::PERMISSION_READ_HEALTH_CHECK, 'label' => 'Read Health Check', 'feature' => 'Health Check'],
            [
                'name' => PermissionConstants::PERMISSION_READ_HEALTH_CHECK_SETTING,
                'label' => 'Read Health Check Setting', 'feature' => 'Health Check',
            ],
            [
                'name' => PermissionConstants::PERMISSION_ACCESS_HEALTH_CHECK_SETTING,
                'label' => 'Access Health Check Setting', 'feature' => 'Health Check',
            ],
            [
                'name' => PermissionConstants::PERMISSION_CREATE_HEALTH_CHECK_SETTING,
                'label' => 'Create Health Check Setting', 'feature' => 'Health Check',
            ],

            // Email Log Permission
            ['name' => PermissionConstants::PERMISSION_ACCESS_EMAIL_LOGS, 'label' => 'Access E-mail Logs', 'feature' => 'Log'],
            ['name' => PermissionConstants::PERMISSION_READ_EMAIL_LOGS, 'label' => 'Read E-mail Logs', 'feature' => 'Log'],

            // @Todo: Referrer related
            // Sale Permissions
            ['name' => PermissionConstants::PERMISSION_ACCESS_SALE, 'label' => 'Access Sale', 'feature' => 'Sale'],
            ['name' => PermissionConstants::PERMISSION_READ_SALE, 'label' => 'Read Sale', 'feature' => 'Sale'],
            ['name' => PermissionConstants::PERMISSION_CREATE_SALE, 'label' => 'Create Sale', 'feature' => 'Sale'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_SALE, 'label' => 'Update Sale', 'feature' => 'Sale'],
            ['name' => PermissionConstants::PERMISSION_DELETE_SALE, 'label' => 'Delete Sale', 'feature' => 'Sale'],

            // Payment Permissions
            ['name' => PermissionConstants::PERMISSION_ACCESS_PAYMENT, 'label' => 'Access Payment', 'feature' => 'Payment'],
            ['name' => PermissionConstants::PERMISSION_READ_PAYMENT, 'label' => 'Read Payment', 'feature' => 'Payment'],
            ['name' => PermissionConstants::PERMISSION_CREATE_PAYMENT, 'label' => 'Create Payment', 'feature' => 'Payment'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_PAYMENT, 'label' => 'Update Payment', 'feature' => 'Payment'],
            ['name' => PermissionConstants::PERMISSION_DELETE_PAYMENT, 'label' => 'Delete Payment', 'feature' => 'Payment'],

            // @Todo: Remove this permissions site followup and service log
            // Permission for site followup
            ['name' => PermissionConstants::PERMISSION_READ_SITE_FOLLOWUP, 'label' => 'Read Site Follow Up', 'feature' => 'Site Follow Up'],
            ['name' => PermissionConstants::PERMISSION_CREATE_SITE_FOLLOWUP, 'label' => 'Create Site Follow Up', 'feature' => 'Site Follow Up'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_SITE_FOLLOWUP, 'label' => 'Update Site Follow Up', 'feature' => 'Site Follow Up'],

            // Permission for site service log
            ['name' => PermissionConstants::PERMISSION_READ_SITE_SERVICE_LOG, 'label' => 'Access Site Service Log', 'feature' => 'Service Log'],
            ['name' => PermissionConstants::PERMISSION_CREATE_SITE_SERVICE_LOG, 'label' => 'Create Site Service Log', 'feature' => 'Service Log'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_SITE_SERVICE_LOG, 'label' => 'Update Site Service Log', 'feature' => 'Service Log'],

            // Note Permission
            [
                'name' => PermissionConstants::PERMISSION_READ_NOTE_SUPPLEMENT_DELIVERIES,
                'label' => 'Read Note Supplement Deliveries', 'feature' => 'Note Device Maintenance',
            ],
            [
                'name' => PermissionConstants::PERMISSION_READ_NOTE_DEVICE_MAINTENANCE,
                'label' => 'Read Note Device Maintenance', 'feature' => 'Note Device Maintenance',
            ],
            ['name' => PermissionConstants::PERMISSION_READ_NOTE_DIT_USER, 'label' => 'Read Note Dit User', 'feature' => 'Note Dit User'],
            ['name' => PermissionConstants::PERMISSION_ACCESS_NOTE, 'label' => 'Access Note', 'feature' => 'Note Dit User'],

        ],
        'carbon_credit' => [
            // Carbon credit claim permissions
            [
                'name' => PermissionConstants::PERMISSION_ACCESS_CARBON_CREDIT_CLAIM,
                'label' => 'Access Carbon Credit Claim', 'feature' => 'Carbon Credit Claim',
            ],
            ['name' => PermissionConstants::PERMISSION_READ_CARBON_CREDIT_CLAIM, 'label' => 'Read Carbon Credit Claim', 'feature' => 'Carbon Credit Claim'],
            [
                'name' => PermissionConstants::PERMISSION_CREATE_CARBON_CREDIT_CLAIM,
                'label' => 'Create Carbon Credit Claim', 'feature' => 'Carbon Credit Claim',
            ],
            [
                'name' => PermissionConstants::PERMISSION_UPDATE_CARBON_CREDIT_CLAIM,
                'label' => 'Update Carbon Credit Claim', 'feature' => 'Carbon Credit Claim',
            ],
            [
                'name' => PermissionConstants::PERMISSION_DELETE_CARBON_CREDIT_CLAIM,
                'label' => 'Delete Carbon Credit Claim', 'feature' => 'Carbon Credit Claim',
            ],
        ],
        'report' => [
            // Reports
            ['name' => PermissionConstants::PERMISSION_ACCESS_REPORT, 'label' => 'Access Report', 'feature' => 'Report'],
            ['name' => PermissionConstants::PERMISSION_DOWNLOAD_REPORT, 'label' => 'Download Report', 'feature' => 'Report'],
        ],
        'udoseag' => [
            // Udose AG
            ['name' => PermissionConstants::ACCESS_UDOSE_AG, 'label' => 'Access Udose Ag', 'feature' => 'UDose Ag'],

            // Permission for udose ag
            ['name' => PermissionConstants::PERMISSION_ACCESS_UDOSE_AG, 'label' => 'Access Udose Ag', 'feature' => 'UDose Ag'],
            ['name' => PermissionConstants::PERMISSION_CREATE_UDOSE_AG, 'label' => 'Create Udose Ag', 'feature' => 'UDose Ag'],
            ['name' => PermissionConstants::PERMISSION_READ_UDOSE_AG, 'label' => 'Read Udose Ag', 'feature' => 'UDose Ag'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_UDOSE_AG, 'label' => 'Update Udose Ag', 'feature' => 'UDose Ag'],
            ['name' => PermissionConstants::PERMISSION_DELETE_UDOSE_AG, 'label' => 'Delete Udose Ag', 'feature' => 'UDose Ag'],
            ['name' => PermissionConstants::PERMISSION_ACCESS_UDOSE_AG_MESSAGE, 'label' => 'Access Udose Ag Message', 'feature' => 'UDose Ag'],
            ['name' => PermissionConstants::PERMISSION_ACCESS_UDOSE_AG_SESSION, 'label' => 'Access Udose Ag Session', 'feature' => 'UDose Ag'],
            ['name' => PermissionConstants::PERMISSION_READ_UDOSE_AG_SESSION, 'label' => 'Read Udose Ag Session', 'feature' => 'UDose Ag'],

            // Permission for paddock
            ['name' => PermissionConstants::PERMISSION_ACCESS_PADDOCK, 'label' => 'Access Paddock', 'feature' => 'Paddock'],
            ['name' => PermissionConstants::PERMISSION_CREATE_PADDOCK, 'label' => 'Create Paddock', 'feature' => 'Paddock'],
            ['name' => PermissionConstants::PERMISSION_READ_PADDOCK, 'label' => 'Read Paddock', 'feature' => 'Paddock'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_PADDOCK, 'label' => 'Update Paddock', 'feature' => 'Paddock'],
            ['name' => PermissionConstants::PERMISSION_DELETE_PADDOCK, 'label' => 'Delete Paddock', 'feature' => 'Paddock'],

            // Crop Permission
            ['name' => PermissionConstants::PERMISSION_ACCESS_CROP, 'label' => 'Access Crop', 'feature' => 'Crop'],
            ['name' => PermissionConstants::PERMISSION_READ_CROP, 'label' => 'Read Crop', 'feature' => 'Crop'],
            ['name' => PermissionConstants::PERMISSION_CREATE_CROP, 'label' => 'Create Crop', 'feature' => 'Crop'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_CROP, 'label' => 'Update Crop', 'feature' => 'Crop'],

            // Crop Life Cycle Permission
            ['name' => PermissionConstants::PERMISSION_ACCESS_CROP_LIFE_CYCLE, 'label' => 'Access Crop Life Cycle', 'feature' => 'Crop Life Cycle'],
            ['name' => PermissionConstants::PERMISSION_READ_CROP_LIFE_CYCLE, 'label' => 'Read Crop Life Cycle', 'feature' => 'Crop Life Cycle'],
            ['name' => PermissionConstants::PERMISSION_CREATE_CROP_LIFE_CYCLE, 'label' => 'Create Crop Life Cycle', 'feature' => 'Crop Life Cycle'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_CROP_LIFE_CYCLE, 'label' => 'Update Crop Life Cycle', 'feature' => 'Crop Life Cycle'],
            ['name' => PermissionConstants::PERMISSION_DELETE_CROP_LIFE_CYCLE, 'label' => 'Delete Crop Life Cycle', 'feature' => 'Crop Life Cycle'],

            // Block Permissions
            ['name' => PermissionConstants::PERMISSION_READ_BLOCK, 'label' => 'Read Block', 'feature' => 'Block'],
            ['name' => PermissionConstants::PERMISSION_CREATE_BLOCK, 'label' => 'Create Block', 'feature' => 'Block'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_BLOCK, 'label' => 'Update Block', 'feature' => 'Block'],
            ['name' => PermissionConstants::PERMISSION_DELETE_BLOCK, 'label' => 'Delete Block', 'feature' => 'Block'],

            // Sub block Permissions
            ['name' => PermissionConstants::PERMISSION_READ_SUB_BLOCK, 'label' => 'Read Sub Block', 'feature' => 'Sub-block'],
            ['name' => PermissionConstants::PERMISSION_CREATE_SUB_BLOCK, 'label' => 'Create Sub Block', 'feature' => 'Sub-block'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_SUB_BLOCK, 'label' => 'Update Sub Block', 'feature' => 'Sub-block'],
            ['name' => PermissionConstants::PERMISSION_DELETE_SUB_BLOCK, 'label' => 'Delete Sub Block', 'feature' => 'Sub-block'],

            // Assigned block Permission
            [
                'name' => PermissionConstants::PERMISSION_READ_ASSIGNED_CROP_TO_BLOCK,
                'label' => 'Read Assigned Crop TO Block', 'feature' => 'Block',
            ],
            [
                'name' => PermissionConstants::PERMISSION_CREATE_ASSIGNED_CROP_TO_BLOCK,
                'label' => 'Create Assigned Crop TO Block', 'feature' => 'Block',
            ],
            [
                'name' => PermissionConstants::PERMISSION_UPDATE_ASSIGNED_CROP_TO_BLOCK,
                'label' => 'Update Assigned Crop TO Block', 'feature' => 'Block',
            ],

            // Assigned sub block Permission
            [
                'name' => PermissionConstants::PERMISSION_READ_ASSIGNED_CROP_TO_SUB_BLOCK,
                'label' => 'Read Assigned Crop TO SUB Block', 'feature' => 'Sub Block',
            ],
            [
                'name' => PermissionConstants::PERMISSION_CREATE_ASSIGNED_CROP_TO_SUB_BLOCK,
                'label' => 'Create Assigned Crop TO SUB Block', 'feature' => 'Sub Block',
            ],
            [
                'name' => PermissionConstants::PERMISSION_UPDATE_ASSIGNED_CROP_TO_SUB_BLOCK,
                'label' => 'Update Assigned Crop TO SUB Block', 'feature' => 'Sub Block',
            ],

            // Fertilizer Permission
            ['name' => PermissionConstants::PERMISSION_ACCESS_FERTILIZER, 'label' => 'Access Fertilizer', 'feature' => 'Fertilizer'],
            ['name' => PermissionConstants::PERMISSION_READ_FERTILIZER, 'label' => 'Read Fertilizer', 'feature' => 'Fertilizer'],
            ['name' => PermissionConstants::PERMISSION_CREATE_FERTILIZER, 'label' => 'Create Fertilizer', 'feature' => 'Fertilizer'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_FERTILIZER, 'label' => 'Update Fertilizer', 'feature' => 'Fertilizer'],
            ['name' => PermissionConstants::PERMISSION_DELETE_FERTILIZER, 'label' => 'Delete Fertilizer', 'feature' => 'Fertilizer'],

            ['name' => PermissionConstants::PERMISSION_ACCESS_UDOSE_AG_ARMED_COMMAND, 'label' => 'Access Udose Ag Armed Command', 'feature' => 'UDose Ag Armed Command'],
            ['name' => PermissionConstants::PERMISSION_READ_UDOSE_AG_ARMED_COMMAND, 'label' => 'Read Udose Ag Armed Command', 'feature' => 'UDose Ag Armed Command'],
            ['name' => PermissionConstants::PERMISSION_CREATE_UDOSE_AG_ARMED_COMMAND, 'label' => 'Create Udose Ag Armed Command', 'feature' => 'UDose Ag Armed Command'],

        ],
        'config' => [
            // Livestock Permission
            ['name' => PermissionConstants::PERMISSION_ACCESS_LIVESTOCK, 'label' => 'Access Livestock', 'feature' => 'Livestock'],
            ['name' => PermissionConstants::PERMISSION_READ_LIVESTOCK, 'label' => 'Read Livestock', 'feature' => 'Livestock'],
            ['name' => PermissionConstants::PERMISSION_CREATE_LIVESTOCK, 'label' => 'Create Livestock', 'feature' => 'Livestock'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_LIVESTOCK, 'label' => 'Update Livestock', 'feature' => 'Livestock'],
            ['name' => PermissionConstants::PERMISSION_DELETE_LIVESTOCK, 'label' => 'Delete Livestock', 'feature' => 'Livestock'],

            // Supplement Permissions
            ['name' => PermissionConstants::PERMISSION_CREATE_SUPPLEMENT, 'label' => 'Create Supplement', 'feature' => 'Supplement'],
            ['name' => PermissionConstants::PERMISSION_READ_SUPPLEMENT, 'label' => 'Read Supplement', 'feature' => 'Supplement'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_SUPPLEMENT, 'label' => 'Update Supplement', 'feature' => 'Supplement'],
            ['name' => PermissionConstants::PERMISSION_DELETE_SUPPLEMENT, 'label' => 'Delete Supplement', 'feature' => 'Supplement'],
            ['name' => PermissionConstants::PERMISSION_ACCESS_SUPPLEMENT, 'label' => 'Access Supplement', 'feature' => 'Supplement'],

            // Supplement Nutrient Permissions
            [
                'name' => PermissionConstants::PERMISSION_CREATE_SUPPLEMENT_NUTRIENT,
                'label' => 'Create Supplement Nutrient', 'feature' => 'Supplement Nutrient',
            ],
            ['name' => PermissionConstants::PERMISSION_READ_SUPPLEMENT_NUTRIENT, 'label' => 'Read Supplement Nutrient', 'feature' => 'Supplement Nutrient'],
            [
                'name' => PermissionConstants::PERMISSION_UPDATE_SUPPLEMENT_NUTRIENT,
                'label' => 'Update Supplement Nutrient', 'feature' => 'Supplement Nutrient',
            ],
            [
                'name' => PermissionConstants::PERMISSION_DELETE_SUPPLEMENT_NUTRIENT,
                'label' => 'Delete Supplement Nutrient', 'feature' => 'Supplement Nutrient',
            ],
            [
                'name' => PermissionConstants::PERMISSION_ACCESS_SUPPLEMENT_NUTRIENT,
                'label' => 'Access Supplement Nutrient', 'feature' => 'Supplement Nutrient',
            ],

            // Tags Permission
            ['name' => PermissionConstants::PERMISSION_ACCESS_TAG, 'label' => 'Access Tag', 'feature' => 'Tag'],
            ['name' => PermissionConstants::PERMISSION_READ_TAG, 'label' => 'Read Tag', 'feature' => 'Tag'],
            ['name' => PermissionConstants::PERMISSION_CREATE_TAG, 'label' => 'Create Tag', 'feature' => 'Tag'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_TAG, 'label' => 'Update Tag', 'feature' => 'Tag'],
            ['name' => PermissionConstants::PERMISSION_DELETE_TAG, 'label' => 'Delete Tag', 'feature' => 'Tag'],

            // Transport Emission Permissions
            [
                'name' => PermissionConstants::PERMISSION_CREATE_TRANSPORT_EMISSION,
                'label' => 'Create Transport Emission', 'feature' => 'Transport Emission',
            ],
            [
                'name' => PermissionConstants::PERMISSION_UPDATE_TRANSPORT_EMISSION,
                'label' => 'Update Transport Emission', 'feature' => 'Transport Emission',
            ],
            ['name' => PermissionConstants::PERMISSION_READ_TRANSPORT_EMISSION, 'label' => 'Read Transport Emission', 'feature' => 'Transport Emission'],
            [
                'name' => PermissionConstants::PERMISSION_ACCESS_TRANSPORT_EMISSION,
                'label' => 'Access Transport Emission', 'feature' => 'Transport Emission',
            ],

            // Supplement Logistics Permissions
            [
                'name' => PermissionConstants::PERMISSION_CREATE_SUPPLEMENT_LOGISTICS,
                'label' => 'Create Supplement Logistics', 'feature' => 'Supplement Logistics',
            ],
            [
                'name' => PermissionConstants::PERMISSION_UPDATE_SUPPLEMENT_LOGISTICS,
                'label' => 'Update Supplement Logistics', 'feature' => 'Supplement Logistics',
            ],
            [
                'name' => PermissionConstants::PERMISSION_READ_SUPPLEMENT_LOGISTICS,
                'label' => 'Read Supplement Logistics', 'feature' => 'Supplement Logistics',
            ],
            [
                'name' => PermissionConstants::PERMISSION_ACCESS_SUPPLEMENT_LOGISTICS,
                'label' => 'Access Supplement Logistics', 'feature' => 'Supplement Logistics',
            ],

            // Alarm Type Permission
            ['name' => PermissionConstants::PERMISSION_ACCESS_ALARM_TYPE, 'label' => 'Access Alarm Type', 'feature' => 'Alarm Type'],
            ['name' => PermissionConstants::PERMISSION_READ_ALARM_TYPE, 'label' => 'Read Alarm Type', 'feature' => 'Alarm Type'],
            ['name' => PermissionConstants::PERMISSION_CREATE_ALARM_TYPE, 'label' => 'Create Alarm Type', 'feature' => 'Alarm Type'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_ALARM_TYPE, 'label' => 'Update Alarm Type', 'feature' => 'Alarm Type'],

            // news permissions
            ['name' => PermissionConstants::PERMISSION_ACCESS_NEWS, 'label' => 'Access News', 'feature' => 'News'],
            ['name' => PermissionConstants::PERMISSION_CREATE_NEWS, 'label' => 'Create News', 'feature' => 'News'],
            ['name' => PermissionConstants::PERMISSION_READ_NEWS, 'label' => 'Read News', 'feature' => 'News'],
            ['name' => PermissionConstants::PERMISSION_UPDATE_NEWS, 'label' => 'Update News', 'feature' => 'News'],
            ['name' => PermissionConstants::PERMISSION_DELETE_NEWS, 'label' => 'Delete News', 'feature' => 'News'],

            // Site prime schedule permissions
            [
                'name' => PermissionConstants::PERMISSION_ACCESS_SITE_PRIME_SCHEDULE,
                'label' => 'Access Site Prime Schedule',
                'feature' => 'Site Prime Schedule',
            ],
            ['name' => PermissionConstants::PERMISSION_READ_SITE_PRIME_SCHEDULE, 'label' => 'Read Site Prime Schedule', 'feature' => 'Site Prime Schedule'],
            [
                'name' => PermissionConstants::PERMISSION_CREATE_SITE_PRIME_SCHEDULE,
                'label' => 'Create Site Prime Schedule',
                'feature' => 'Site Prime Schedule',
            ],
            [
                'name' => PermissionConstants::PERMISSION_UPDATE_SITE_PRIME_SCHEDULE,
                'label' => 'Update Site Prime Schedule',
                'feature' => 'Site Prime Schedule',
            ],
            [
                'name' => PermissionConstants::PERMISSION_DELETE_SITE_PRIME_SCHEDULE,
                'label' => 'Delete Site Prime Schedule',
                'feature' => 'Site Prime Schedule',
            ],

            // BT Admin Permissions
            ['name' => PermissionConstants::PERMISSION_ACCESS_BT_ADMIN, 'label' => 'Access Bt Admin', 'feature' => 'Bt Admin'],

        ],
    ],
];
