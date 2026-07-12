<?php declare(strict_types = 1);

// ftm-/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v5-2.3.2',
   'data' => 
  array (
    0 => 
    array (
      'c81194cb652dd9c6dfc1c2974f1abb55' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Models',
         'uses' => 
        array (
          'orderchannel' => 'App\\Enums\\OrderChannel',
          'orderstatus' => 'App\\Enums\\OrderStatus',
          'paymentmethod' => 'App\\Enums\\PaymentMethod',
          'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
          'orderfactory' => 'Database\\Factories\\OrderFactory',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
          'carbon' => 'Illuminate\\Support\\Carbon',
          'logsactivity' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => NULL,
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'e506ad07de342ba2286cd263c021020a' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Models\\Concerns',
         'uses' => 
        array (
          'tenantscope' => 'App\\Models\\Scopes\\TenantScope',
          'tenant' => 'App\\Models\\Tenant',
          'tenantcontext' => 'App\\Support\\Tenancy\\TenantContext',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => NULL,
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'App\\Models\\Concerns\\BelongsToTenant',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'App\\Models\\Concerns\\BelongsToTenant',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '3b1807b8da604e421ada7165137cd65f' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Models\\Concerns',
         'uses' => 
        array (
          'tenantscope' => 'App\\Models\\Scopes\\TenantScope',
          'tenant' => 'App\\Models\\Tenant',
          'tenantcontext' => 'App\\Support\\Tenancy\\TenantContext',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'bootBelongsToTenant',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'App\\Models\\Concerns\\BelongsToTenant',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'App\\Models\\Concerns\\BelongsToTenant',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '3f4d219c7f5149dbcf47ed10eb43422f' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Models\\Concerns',
         'uses' => 
        array (
          'tenantscope' => 'App\\Models\\Scopes\\TenantScope',
          'tenant' => 'App\\Models\\Tenant',
          'tenantcontext' => 'App\\Support\\Tenancy\\TenantContext',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'tenant',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'App\\Models\\Concerns\\BelongsToTenant',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'App\\Models\\Concerns\\BelongsToTenant',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '7b163fe43b102fd0fac9187258e052e4' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent\\Factories',
         'uses' => 
        array (
          'usefactory' => 'Illuminate\\Database\\Eloquent\\Attributes\\UseFactory',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => NULL,
         'templatePhpDocNodes' => 
        array (
          'TFactory' => 
          array (
            0 => '@template',
            1 => 
            \PHPStan\PhpDocParser\Ast\PhpDoc\TemplateTagValueNode::__set_state(array(
               'name' => 'TFactory',
               'bound' => 
              \PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode::__set_state(array(
                 'name' => '\\Illuminate\\Database\\Eloquent\\Factories\\Factory',
                 'attributes' => 
                array (
                  'startLine' => 2,
                  'endLine' => 2,
                ),
              )),
               'default' => NULL,
               'lowerBound' => NULL,
               'description' => '',
               'attributes' => 
              array (
                'startLine' => 2,
                'endLine' => 2,
              ),
            )),
          ),
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          3 => NULL,
          4 => '/** @use HasFactory<OrderFactory> */',
        ),
      )),
      'd86a638aa9eab55aa43c109a91cf816e' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent\\Factories',
         'uses' => 
        array (
          'usefactory' => 'Illuminate\\Database\\Eloquent\\Attributes\\UseFactory',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'factory',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Illuminate\\Database\\Eloquent\\Factories',
           'uses' => 
          array (
            'usefactory' => 'Illuminate\\Database\\Eloquent\\Attributes\\UseFactory',
          ),
           'className' => 'App\\Models\\Order',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
            'TFactory' => 
            array (
              0 => '@template',
              1 => 
              \PHPStan\PhpDocParser\Ast\PhpDoc\TemplateTagValueNode::__set_state(array(
                 'name' => 'TFactory',
                 'bound' => 
                \PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode::__set_state(array(
                   'name' => '\\Illuminate\\Database\\Eloquent\\Factories\\Factory',
                   'attributes' => 
                  array (
                    'startLine' => 2,
                    'endLine' => 2,
                  ),
                )),
                 'default' => NULL,
                 'lowerBound' => NULL,
                 'description' => '',
                 'attributes' => 
                array (
                  'startLine' => 2,
                  'endLine' => 2,
                ),
              )),
            ),
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          3 => NULL,
          4 => '/** @use HasFactory<OrderFactory> */',
        ),
      )),
      '684358c9555cd500b65423a79552519b' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent\\Factories',
         'uses' => 
        array (
          'usefactory' => 'Illuminate\\Database\\Eloquent\\Attributes\\UseFactory',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'newFactory',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Illuminate\\Database\\Eloquent\\Factories',
           'uses' => 
          array (
            'usefactory' => 'Illuminate\\Database\\Eloquent\\Attributes\\UseFactory',
          ),
           'className' => 'App\\Models\\Order',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
            'TFactory' => 
            array (
              0 => '@template',
              1 => 
              \PHPStan\PhpDocParser\Ast\PhpDoc\TemplateTagValueNode::__set_state(array(
                 'name' => 'TFactory',
                 'bound' => 
                \PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode::__set_state(array(
                   'name' => '\\Illuminate\\Database\\Eloquent\\Factories\\Factory',
                   'attributes' => 
                  array (
                    'startLine' => 2,
                    'endLine' => 2,
                  ),
                )),
                 'default' => NULL,
                 'lowerBound' => NULL,
                 'description' => '',
                 'attributes' => 
                array (
                  'startLine' => 2,
                  'endLine' => 2,
                ),
              )),
            ),
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          3 => NULL,
          4 => '/** @use HasFactory<OrderFactory> */',
        ),
      )),
      '195db0ca96b12bb2747cdeec04120dec' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Illuminate\\Database\\Eloquent\\Factories',
         'uses' => 
        array (
          'usefactory' => 'Illuminate\\Database\\Eloquent\\Attributes\\UseFactory',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'getUseFactoryAttribute',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'Illuminate\\Database\\Eloquent\\Factories',
           'uses' => 
          array (
            'usefactory' => 'Illuminate\\Database\\Eloquent\\Attributes\\UseFactory',
          ),
           'className' => 'App\\Models\\Order',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
            'TFactory' => 
            array (
              0 => '@template',
              1 => 
              \PHPStan\PhpDocParser\Ast\PhpDoc\TemplateTagValueNode::__set_state(array(
                 'name' => 'TFactory',
                 'bound' => 
                \PHPStan\PhpDocParser\Ast\Type\IdentifierTypeNode::__set_state(array(
                   'name' => '\\Illuminate\\Database\\Eloquent\\Factories\\Factory',
                   'attributes' => 
                  array (
                    'startLine' => 2,
                    'endLine' => 2,
                  ),
                )),
                 'default' => NULL,
                 'lowerBound' => NULL,
                 'description' => '',
                 'attributes' => 
                array (
                  'startLine' => 2,
                  'endLine' => 2,
                ),
              )),
            ),
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          3 => NULL,
          4 => '/** @use HasFactory<OrderFactory> */',
        ),
      )),
      'd9ed5289a1784190d38f7bf3d8685508' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Spatie\\Activitylog\\Models\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'morphmany' => 'Illuminate\\Database\\Eloquent\\Relations\\MorphMany',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'collection' => 'Illuminate\\Support\\Collection',
          'str' => 'Illuminate\\Support\\Str',
          'activityevent' => 'Spatie\\Activitylog\\Enums\\ActivityEvent',
          'activity' => 'Spatie\\Activitylog\\Models\\Activity',
          'activitylogger' => 'Spatie\\Activitylog\\Support\\ActivityLogger',
          'activitylogstatus' => 'Spatie\\Activitylog\\Support\\ActivityLogStatus',
          'changedetector' => 'Spatie\\Activitylog\\Support\\ChangeDetector',
          'config' => 'Spatie\\Activitylog\\Support\\Config',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => NULL,
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          3 => NULL,
          4 => NULL,
        ),
      )),
      'fa33130ba94f3b2396d5f9fe815860ac' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Spatie\\Activitylog\\Models\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'morphmany' => 'Illuminate\\Database\\Eloquent\\Relations\\MorphMany',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'collection' => 'Illuminate\\Support\\Collection',
          'str' => 'Illuminate\\Support\\Str',
          'activityevent' => 'Spatie\\Activitylog\\Enums\\ActivityEvent',
          'activity' => 'Spatie\\Activitylog\\Models\\Activity',
          'activitylogger' => 'Spatie\\Activitylog\\Support\\ActivityLogger',
          'activitylogstatus' => 'Spatie\\Activitylog\\Support\\ActivityLogStatus',
          'changedetector' => 'Spatie\\Activitylog\\Support\\ChangeDetector',
          'config' => 'Spatie\\Activitylog\\Support\\Config',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'getActivitylogOptions',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '310f70ba2c338d038dc78b8aad1716b3' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Spatie\\Activitylog\\Models\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'morphmany' => 'Illuminate\\Database\\Eloquent\\Relations\\MorphMany',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'collection' => 'Illuminate\\Support\\Collection',
          'str' => 'Illuminate\\Support\\Str',
          'activityevent' => 'Spatie\\Activitylog\\Enums\\ActivityEvent',
          'activity' => 'Spatie\\Activitylog\\Models\\Activity',
          'activitylogger' => 'Spatie\\Activitylog\\Support\\ActivityLogger',
          'activitylogstatus' => 'Spatie\\Activitylog\\Support\\ActivityLogStatus',
          'changedetector' => 'Spatie\\Activitylog\\Support\\ChangeDetector',
          'config' => 'Spatie\\Activitylog\\Support\\Config',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'bootLogsActivity',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          3 => NULL,
          4 => NULL,
        ),
      )),
      'e742984979a09c71d791f0c47dd4c64a' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Spatie\\Activitylog\\Models\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'morphmany' => 'Illuminate\\Database\\Eloquent\\Relations\\MorphMany',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'collection' => 'Illuminate\\Support\\Collection',
          'str' => 'Illuminate\\Support\\Str',
          'activityevent' => 'Spatie\\Activitylog\\Enums\\ActivityEvent',
          'activity' => 'Spatie\\Activitylog\\Models\\Activity',
          'activitylogger' => 'Spatie\\Activitylog\\Support\\ActivityLogger',
          'activitylogstatus' => 'Spatie\\Activitylog\\Support\\ActivityLogStatus',
          'changedetector' => 'Spatie\\Activitylog\\Support\\ChangeDetector',
          'config' => 'Spatie\\Activitylog\\Support\\Config',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'disableLogging',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '1343ca1b7bcce3ae0cb045fd1cccaf6a' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Spatie\\Activitylog\\Models\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'morphmany' => 'Illuminate\\Database\\Eloquent\\Relations\\MorphMany',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'collection' => 'Illuminate\\Support\\Collection',
          'str' => 'Illuminate\\Support\\Str',
          'activityevent' => 'Spatie\\Activitylog\\Enums\\ActivityEvent',
          'activity' => 'Spatie\\Activitylog\\Models\\Activity',
          'activitylogger' => 'Spatie\\Activitylog\\Support\\ActivityLogger',
          'activitylogstatus' => 'Spatie\\Activitylog\\Support\\ActivityLogStatus',
          'changedetector' => 'Spatie\\Activitylog\\Support\\ChangeDetector',
          'config' => 'Spatie\\Activitylog\\Support\\Config',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'enableLogging',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '26cedc17ad0d8be4917aea990560e14e' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Spatie\\Activitylog\\Models\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'morphmany' => 'Illuminate\\Database\\Eloquent\\Relations\\MorphMany',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'collection' => 'Illuminate\\Support\\Collection',
          'str' => 'Illuminate\\Support\\Str',
          'activityevent' => 'Spatie\\Activitylog\\Enums\\ActivityEvent',
          'activity' => 'Spatie\\Activitylog\\Models\\Activity',
          'activitylogger' => 'Spatie\\Activitylog\\Support\\ActivityLogger',
          'activitylogstatus' => 'Spatie\\Activitylog\\Support\\ActivityLogStatus',
          'changedetector' => 'Spatie\\Activitylog\\Support\\ChangeDetector',
          'config' => 'Spatie\\Activitylog\\Support\\Config',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'activitiesAsSubject',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          3 => NULL,
          4 => NULL,
        ),
      )),
      'e3b64142ed8b197c64979cbdf1959132' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Spatie\\Activitylog\\Models\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'morphmany' => 'Illuminate\\Database\\Eloquent\\Relations\\MorphMany',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'collection' => 'Illuminate\\Support\\Collection',
          'str' => 'Illuminate\\Support\\Str',
          'activityevent' => 'Spatie\\Activitylog\\Enums\\ActivityEvent',
          'activity' => 'Spatie\\Activitylog\\Models\\Activity',
          'activitylogger' => 'Spatie\\Activitylog\\Support\\ActivityLogger',
          'activitylogstatus' => 'Spatie\\Activitylog\\Support\\ActivityLogStatus',
          'changedetector' => 'Spatie\\Activitylog\\Support\\ChangeDetector',
          'config' => 'Spatie\\Activitylog\\Support\\Config',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'getDescriptionForEvent',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '560d14c597198af4bf135b83256db560' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Spatie\\Activitylog\\Models\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'morphmany' => 'Illuminate\\Database\\Eloquent\\Relations\\MorphMany',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'collection' => 'Illuminate\\Support\\Collection',
          'str' => 'Illuminate\\Support\\Str',
          'activityevent' => 'Spatie\\Activitylog\\Enums\\ActivityEvent',
          'activity' => 'Spatie\\Activitylog\\Models\\Activity',
          'activitylogger' => 'Spatie\\Activitylog\\Support\\ActivityLogger',
          'activitylogstatus' => 'Spatie\\Activitylog\\Support\\ActivityLogStatus',
          'changedetector' => 'Spatie\\Activitylog\\Support\\ChangeDetector',
          'config' => 'Spatie\\Activitylog\\Support\\Config',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'getLogNameToUse',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          3 => NULL,
          4 => NULL,
        ),
      )),
      'd75cfe02b8f88091d2cba1d606e871ff' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Spatie\\Activitylog\\Models\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'morphmany' => 'Illuminate\\Database\\Eloquent\\Relations\\MorphMany',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'collection' => 'Illuminate\\Support\\Collection',
          'str' => 'Illuminate\\Support\\Str',
          'activityevent' => 'Spatie\\Activitylog\\Enums\\ActivityEvent',
          'activity' => 'Spatie\\Activitylog\\Models\\Activity',
          'activitylogger' => 'Spatie\\Activitylog\\Support\\ActivityLogger',
          'activitylogstatus' => 'Spatie\\Activitylog\\Support\\ActivityLogStatus',
          'changedetector' => 'Spatie\\Activitylog\\Support\\ChangeDetector',
          'config' => 'Spatie\\Activitylog\\Support\\Config',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'eventsToBeRecorded',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '078b2bc9c8df2333f485106936c0b978' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Spatie\\Activitylog\\Models\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'morphmany' => 'Illuminate\\Database\\Eloquent\\Relations\\MorphMany',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'collection' => 'Illuminate\\Support\\Collection',
          'str' => 'Illuminate\\Support\\Str',
          'activityevent' => 'Spatie\\Activitylog\\Enums\\ActivityEvent',
          'activity' => 'Spatie\\Activitylog\\Models\\Activity',
          'activitylogger' => 'Spatie\\Activitylog\\Support\\ActivityLogger',
          'activitylogstatus' => 'Spatie\\Activitylog\\Support\\ActivityLogStatus',
          'changedetector' => 'Spatie\\Activitylog\\Support\\ChangeDetector',
          'config' => 'Spatie\\Activitylog\\Support\\Config',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'shouldLogEvent',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '708dec7acefae3f4efc86004cec4f1a7' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Spatie\\Activitylog\\Models\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'morphmany' => 'Illuminate\\Database\\Eloquent\\Relations\\MorphMany',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'collection' => 'Illuminate\\Support\\Collection',
          'str' => 'Illuminate\\Support\\Str',
          'activityevent' => 'Spatie\\Activitylog\\Enums\\ActivityEvent',
          'activity' => 'Spatie\\Activitylog\\Models\\Activity',
          'activitylogger' => 'Spatie\\Activitylog\\Support\\ActivityLogger',
          'activitylogstatus' => 'Spatie\\Activitylog\\Support\\ActivityLogStatus',
          'changedetector' => 'Spatie\\Activitylog\\Support\\ChangeDetector',
          'config' => 'Spatie\\Activitylog\\Support\\Config',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'isRestoring',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          3 => NULL,
          4 => NULL,
        ),
      )),
      'b006c45a1bc37d3a8e46b5598cce1d1f' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Spatie\\Activitylog\\Models\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'morphmany' => 'Illuminate\\Database\\Eloquent\\Relations\\MorphMany',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'collection' => 'Illuminate\\Support\\Collection',
          'str' => 'Illuminate\\Support\\Str',
          'activityevent' => 'Spatie\\Activitylog\\Enums\\ActivityEvent',
          'activity' => 'Spatie\\Activitylog\\Models\\Activity',
          'activitylogger' => 'Spatie\\Activitylog\\Support\\ActivityLogger',
          'activitylogstatus' => 'Spatie\\Activitylog\\Support\\ActivityLogStatus',
          'changedetector' => 'Spatie\\Activitylog\\Support\\ChangeDetector',
          'config' => 'Spatie\\Activitylog\\Support\\Config',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'hasChangedAttributesBeyondIgnored',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '060ed87c491fe1708e852b72f84a8e0b' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Spatie\\Activitylog\\Models\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'morphmany' => 'Illuminate\\Database\\Eloquent\\Relations\\MorphMany',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'collection' => 'Illuminate\\Support\\Collection',
          'str' => 'Illuminate\\Support\\Str',
          'activityevent' => 'Spatie\\Activitylog\\Enums\\ActivityEvent',
          'activity' => 'Spatie\\Activitylog\\Models\\Activity',
          'activitylogger' => 'Spatie\\Activitylog\\Support\\ActivityLogger',
          'activitylogstatus' => 'Spatie\\Activitylog\\Support\\ActivityLogStatus',
          'changedetector' => 'Spatie\\Activitylog\\Support\\ChangeDetector',
          'config' => 'Spatie\\Activitylog\\Support\\Config',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'attributesToBeLogged',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          3 => NULL,
          4 => NULL,
        ),
      )),
      'cc18f48f4fd95466a1a07b9bf76c25d6' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Spatie\\Activitylog\\Models\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'morphmany' => 'Illuminate\\Database\\Eloquent\\Relations\\MorphMany',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'collection' => 'Illuminate\\Support\\Collection',
          'str' => 'Illuminate\\Support\\Str',
          'activityevent' => 'Spatie\\Activitylog\\Enums\\ActivityEvent',
          'activity' => 'Spatie\\Activitylog\\Models\\Activity',
          'activitylogger' => 'Spatie\\Activitylog\\Support\\ActivityLogger',
          'activitylogstatus' => 'Spatie\\Activitylog\\Support\\ActivityLogStatus',
          'changedetector' => 'Spatie\\Activitylog\\Support\\ChangeDetector',
          'config' => 'Spatie\\Activitylog\\Support\\Config',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'fillableAttributes',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '9be06fd9d5faccf911404196122b0641' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Spatie\\Activitylog\\Models\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'morphmany' => 'Illuminate\\Database\\Eloquent\\Relations\\MorphMany',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'collection' => 'Illuminate\\Support\\Collection',
          'str' => 'Illuminate\\Support\\Str',
          'activityevent' => 'Spatie\\Activitylog\\Enums\\ActivityEvent',
          'activity' => 'Spatie\\Activitylog\\Models\\Activity',
          'activitylogger' => 'Spatie\\Activitylog\\Support\\ActivityLogger',
          'activitylogstatus' => 'Spatie\\Activitylog\\Support\\ActivityLogStatus',
          'changedetector' => 'Spatie\\Activitylog\\Support\\ChangeDetector',
          'config' => 'Spatie\\Activitylog\\Support\\Config',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'unguardedAttributes',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          3 => NULL,
          4 => NULL,
        ),
      )),
      'ecfad6939207c36e2e8c387f5f105258' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Spatie\\Activitylog\\Models\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'morphmany' => 'Illuminate\\Database\\Eloquent\\Relations\\MorphMany',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'collection' => 'Illuminate\\Support\\Collection',
          'str' => 'Illuminate\\Support\\Str',
          'activityevent' => 'Spatie\\Activitylog\\Enums\\ActivityEvent',
          'activity' => 'Spatie\\Activitylog\\Models\\Activity',
          'activitylogger' => 'Spatie\\Activitylog\\Support\\ActivityLogger',
          'activitylogstatus' => 'Spatie\\Activitylog\\Support\\ActivityLogStatus',
          'changedetector' => 'Spatie\\Activitylog\\Support\\ChangeDetector',
          'config' => 'Spatie\\Activitylog\\Support\\Config',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'explicitAttributes',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '5aa41d6fd7cffe7679dc5e55ce2eeb7c' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Spatie\\Activitylog\\Models\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'morphmany' => 'Illuminate\\Database\\Eloquent\\Relations\\MorphMany',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'collection' => 'Illuminate\\Support\\Collection',
          'str' => 'Illuminate\\Support\\Str',
          'activityevent' => 'Spatie\\Activitylog\\Enums\\ActivityEvent',
          'activity' => 'Spatie\\Activitylog\\Models\\Activity',
          'activitylogger' => 'Spatie\\Activitylog\\Support\\ActivityLogger',
          'activitylogstatus' => 'Spatie\\Activitylog\\Support\\ActivityLogStatus',
          'changedetector' => 'Spatie\\Activitylog\\Support\\ChangeDetector',
          'config' => 'Spatie\\Activitylog\\Support\\Config',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'excludedAttributes',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '78f8d00243b3cc54326a7e01f41e77df' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Spatie\\Activitylog\\Models\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'morphmany' => 'Illuminate\\Database\\Eloquent\\Relations\\MorphMany',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'collection' => 'Illuminate\\Support\\Collection',
          'str' => 'Illuminate\\Support\\Str',
          'activityevent' => 'Spatie\\Activitylog\\Enums\\ActivityEvent',
          'activity' => 'Spatie\\Activitylog\\Models\\Activity',
          'activitylogger' => 'Spatie\\Activitylog\\Support\\ActivityLogger',
          'activitylogstatus' => 'Spatie\\Activitylog\\Support\\ActivityLogStatus',
          'changedetector' => 'Spatie\\Activitylog\\Support\\ChangeDetector',
          'config' => 'Spatie\\Activitylog\\Support\\Config',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'buildChanges',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '53af42c4a95d9bdffb8bfcdebd188e65' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Spatie\\Activitylog\\Models\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'morphmany' => 'Illuminate\\Database\\Eloquent\\Relations\\MorphMany',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'collection' => 'Illuminate\\Support\\Collection',
          'str' => 'Illuminate\\Support\\Str',
          'activityevent' => 'Spatie\\Activitylog\\Enums\\ActivityEvent',
          'activity' => 'Spatie\\Activitylog\\Models\\Activity',
          'activitylogger' => 'Spatie\\Activitylog\\Support\\ActivityLogger',
          'activitylogstatus' => 'Spatie\\Activitylog\\Support\\ActivityLogStatus',
          'changedetector' => 'Spatie\\Activitylog\\Support\\ChangeDetector',
          'config' => 'Spatie\\Activitylog\\Support\\Config',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'resolveModelForLogging',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '9750a8f55acdebec3294443360388dd6' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Spatie\\Activitylog\\Models\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'morphmany' => 'Illuminate\\Database\\Eloquent\\Relations\\MorphMany',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'collection' => 'Illuminate\\Support\\Collection',
          'str' => 'Illuminate\\Support\\Str',
          'activityevent' => 'Spatie\\Activitylog\\Enums\\ActivityEvent',
          'activity' => 'Spatie\\Activitylog\\Models\\Activity',
          'activitylogger' => 'Spatie\\Activitylog\\Support\\ActivityLogger',
          'activitylogstatus' => 'Spatie\\Activitylog\\Support\\ActivityLogStatus',
          'changedetector' => 'Spatie\\Activitylog\\Support\\ChangeDetector',
          'config' => 'Spatie\\Activitylog\\Support\\Config',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'shouldSkipEmptyLog',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '05d775549ee3cff335504a3685445476' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Spatie\\Activitylog\\Models\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'morphmany' => 'Illuminate\\Database\\Eloquent\\Relations\\MorphMany',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'collection' => 'Illuminate\\Support\\Collection',
          'str' => 'Illuminate\\Support\\Str',
          'activityevent' => 'Spatie\\Activitylog\\Enums\\ActivityEvent',
          'activity' => 'Spatie\\Activitylog\\Models\\Activity',
          'activitylogger' => 'Spatie\\Activitylog\\Support\\ActivityLogger',
          'activitylogstatus' => 'Spatie\\Activitylog\\Support\\ActivityLogStatus',
          'changedetector' => 'Spatie\\Activitylog\\Support\\ChangeDetector',
          'config' => 'Spatie\\Activitylog\\Support\\Config',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'isUpdatedEvent',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '4b8db9e1b03835fb06b4a08d7be053e4' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Spatie\\Activitylog\\Models\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'morphmany' => 'Illuminate\\Database\\Eloquent\\Relations\\MorphMany',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'collection' => 'Illuminate\\Support\\Collection',
          'str' => 'Illuminate\\Support\\Str',
          'activityevent' => 'Spatie\\Activitylog\\Enums\\ActivityEvent',
          'activity' => 'Spatie\\Activitylog\\Models\\Activity',
          'activitylogger' => 'Spatie\\Activitylog\\Support\\ActivityLogger',
          'activitylogstatus' => 'Spatie\\Activitylog\\Support\\ActivityLogStatus',
          'changedetector' => 'Spatie\\Activitylog\\Support\\ChangeDetector',
          'config' => 'Spatie\\Activitylog\\Support\\Config',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'isDeletedEvent',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          3 => NULL,
          4 => NULL,
        ),
      )),
      'd567ed67fe596ac877144a085569a83c' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Spatie\\Activitylog\\Models\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'morphmany' => 'Illuminate\\Database\\Eloquent\\Relations\\MorphMany',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'collection' => 'Illuminate\\Support\\Collection',
          'str' => 'Illuminate\\Support\\Str',
          'activityevent' => 'Spatie\\Activitylog\\Enums\\ActivityEvent',
          'activity' => 'Spatie\\Activitylog\\Models\\Activity',
          'activitylogger' => 'Spatie\\Activitylog\\Support\\ActivityLogger',
          'activitylogstatus' => 'Spatie\\Activitylog\\Support\\ActivityLogStatus',
          'changedetector' => 'Spatie\\Activitylog\\Support\\ChangeDetector',
          'config' => 'Spatie\\Activitylog\\Support\\Config',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'extractChanges',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '9014765ac6ca0f1fcaa45b3d853fa775' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Spatie\\Activitylog\\Models\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'morphmany' => 'Illuminate\\Database\\Eloquent\\Relations\\MorphMany',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'collection' => 'Illuminate\\Support\\Collection',
          'str' => 'Illuminate\\Support\\Str',
          'activityevent' => 'Spatie\\Activitylog\\Enums\\ActivityEvent',
          'activity' => 'Spatie\\Activitylog\\Models\\Activity',
          'activitylogger' => 'Spatie\\Activitylog\\Support\\ActivityLogger',
          'activitylogstatus' => 'Spatie\\Activitylog\\Support\\ActivityLogStatus',
          'changedetector' => 'Spatie\\Activitylog\\Support\\ChangeDetector',
          'config' => 'Spatie\\Activitylog\\Support\\Config',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'resolveAttributeValue',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          3 => NULL,
          4 => NULL,
        ),
      )),
      '5b383d101d2ffb17663f4b0c5eb83bfd' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'Spatie\\Activitylog\\Models\\Concerns',
         'uses' => 
        array (
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'morphmany' => 'Illuminate\\Database\\Eloquent\\Relations\\MorphMany',
          'softdeletes' => 'Illuminate\\Database\\Eloquent\\SoftDeletes',
          'collection' => 'Illuminate\\Support\\Collection',
          'str' => 'Illuminate\\Support\\Str',
          'activityevent' => 'Spatie\\Activitylog\\Enums\\ActivityEvent',
          'activity' => 'Spatie\\Activitylog\\Models\\Activity',
          'activitylogger' => 'Spatie\\Activitylog\\Support\\ActivityLogger',
          'activitylogstatus' => 'Spatie\\Activitylog\\Support\\ActivityLogStatus',
          'changedetector' => 'Spatie\\Activitylog\\Support\\ChangeDetector',
          'config' => 'Spatie\\Activitylog\\Support\\Config',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'formatAttributeValue',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => NULL,
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
         'traitData' => 
        array (
          0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
          1 => 'App\\Models\\Order',
          2 => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          3 => NULL,
          4 => NULL,
        ),
      )),
      'e240c494b89c010afd3555e7e4b8d0cd' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Models',
         'uses' => 
        array (
          'orderchannel' => 'App\\Enums\\OrderChannel',
          'orderstatus' => 'App\\Enums\\OrderStatus',
          'paymentmethod' => 'App\\Enums\\PaymentMethod',
          'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
          'orderfactory' => 'Database\\Factories\\OrderFactory',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
          'carbon' => 'Illuminate\\Support\\Carbon',
          'logsactivity' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'casts',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Models',
           'uses' => 
          array (
            'orderchannel' => 'App\\Enums\\OrderChannel',
            'orderstatus' => 'App\\Enums\\OrderStatus',
            'paymentmethod' => 'App\\Enums\\PaymentMethod',
            'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
            'orderfactory' => 'Database\\Factories\\OrderFactory',
            'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
            'model' => 'Illuminate\\Database\\Eloquent\\Model',
            'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            'carbon' => 'Illuminate\\Support\\Carbon',
            'logsactivity' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
            'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
          ),
           'className' => 'App\\Models\\Order',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => NULL,
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'ee92c4db1c642cf555dd7d343bc4fb0e' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Models',
         'uses' => 
        array (
          'orderchannel' => 'App\\Enums\\OrderChannel',
          'orderstatus' => 'App\\Enums\\OrderStatus',
          'paymentmethod' => 'App\\Enums\\PaymentMethod',
          'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
          'orderfactory' => 'Database\\Factories\\OrderFactory',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
          'carbon' => 'Illuminate\\Support\\Carbon',
          'logsactivity' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'getActivitylogOptions',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Models',
           'uses' => 
          array (
            'orderchannel' => 'App\\Enums\\OrderChannel',
            'orderstatus' => 'App\\Enums\\OrderStatus',
            'paymentmethod' => 'App\\Enums\\PaymentMethod',
            'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
            'orderfactory' => 'Database\\Factories\\OrderFactory',
            'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
            'model' => 'Illuminate\\Database\\Eloquent\\Model',
            'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            'carbon' => 'Illuminate\\Support\\Carbon',
            'logsactivity' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
            'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
          ),
           'className' => 'App\\Models\\Order',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => NULL,
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'd4ff41e2fd47392c5af798c2938cf285' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Models',
         'uses' => 
        array (
          'orderchannel' => 'App\\Enums\\OrderChannel',
          'orderstatus' => 'App\\Enums\\OrderStatus',
          'paymentmethod' => 'App\\Enums\\PaymentMethod',
          'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
          'orderfactory' => 'Database\\Factories\\OrderFactory',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
          'carbon' => 'Illuminate\\Support\\Carbon',
          'logsactivity' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'customer',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Models',
           'uses' => 
          array (
            'orderchannel' => 'App\\Enums\\OrderChannel',
            'orderstatus' => 'App\\Enums\\OrderStatus',
            'paymentmethod' => 'App\\Enums\\PaymentMethod',
            'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
            'orderfactory' => 'Database\\Factories\\OrderFactory',
            'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
            'model' => 'Illuminate\\Database\\Eloquent\\Model',
            'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            'carbon' => 'Illuminate\\Support\\Carbon',
            'logsactivity' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
            'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
          ),
           'className' => 'App\\Models\\Order',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => NULL,
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '596bcc2f90775ba30b9e0422339d246a' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Models',
         'uses' => 
        array (
          'orderchannel' => 'App\\Enums\\OrderChannel',
          'orderstatus' => 'App\\Enums\\OrderStatus',
          'paymentmethod' => 'App\\Enums\\PaymentMethod',
          'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
          'orderfactory' => 'Database\\Factories\\OrderFactory',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
          'carbon' => 'Illuminate\\Support\\Carbon',
          'logsactivity' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'warehouse',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Models',
           'uses' => 
          array (
            'orderchannel' => 'App\\Enums\\OrderChannel',
            'orderstatus' => 'App\\Enums\\OrderStatus',
            'paymentmethod' => 'App\\Enums\\PaymentMethod',
            'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
            'orderfactory' => 'Database\\Factories\\OrderFactory',
            'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
            'model' => 'Illuminate\\Database\\Eloquent\\Model',
            'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            'carbon' => 'Illuminate\\Support\\Carbon',
            'logsactivity' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
            'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
          ),
           'className' => 'App\\Models\\Order',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => NULL,
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'e8fcc26422aa9d5117a462437e75ba7f' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Models',
         'uses' => 
        array (
          'orderchannel' => 'App\\Enums\\OrderChannel',
          'orderstatus' => 'App\\Enums\\OrderStatus',
          'paymentmethod' => 'App\\Enums\\PaymentMethod',
          'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
          'orderfactory' => 'Database\\Factories\\OrderFactory',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
          'carbon' => 'Illuminate\\Support\\Carbon',
          'logsactivity' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'assignee',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Models',
           'uses' => 
          array (
            'orderchannel' => 'App\\Enums\\OrderChannel',
            'orderstatus' => 'App\\Enums\\OrderStatus',
            'paymentmethod' => 'App\\Enums\\PaymentMethod',
            'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
            'orderfactory' => 'Database\\Factories\\OrderFactory',
            'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
            'model' => 'Illuminate\\Database\\Eloquent\\Model',
            'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            'carbon' => 'Illuminate\\Support\\Carbon',
            'logsactivity' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
            'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
          ),
           'className' => 'App\\Models\\Order',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => NULL,
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'e84384f9b351fc0704c28b6d4375f7c8' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Models',
         'uses' => 
        array (
          'orderchannel' => 'App\\Enums\\OrderChannel',
          'orderstatus' => 'App\\Enums\\OrderStatus',
          'paymentmethod' => 'App\\Enums\\PaymentMethod',
          'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
          'orderfactory' => 'Database\\Factories\\OrderFactory',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
          'carbon' => 'Illuminate\\Support\\Carbon',
          'logsactivity' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'items',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Models',
           'uses' => 
          array (
            'orderchannel' => 'App\\Enums\\OrderChannel',
            'orderstatus' => 'App\\Enums\\OrderStatus',
            'paymentmethod' => 'App\\Enums\\PaymentMethod',
            'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
            'orderfactory' => 'Database\\Factories\\OrderFactory',
            'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
            'model' => 'Illuminate\\Database\\Eloquent\\Model',
            'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            'carbon' => 'Illuminate\\Support\\Carbon',
            'logsactivity' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
            'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
          ),
           'className' => 'App\\Models\\Order',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => NULL,
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      '27eb1d3d473c29566310c7c556c50394' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Models',
         'uses' => 
        array (
          'orderchannel' => 'App\\Enums\\OrderChannel',
          'orderstatus' => 'App\\Enums\\OrderStatus',
          'paymentmethod' => 'App\\Enums\\PaymentMethod',
          'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
          'orderfactory' => 'Database\\Factories\\OrderFactory',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
          'carbon' => 'Illuminate\\Support\\Carbon',
          'logsactivity' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'shipments',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Models',
           'uses' => 
          array (
            'orderchannel' => 'App\\Enums\\OrderChannel',
            'orderstatus' => 'App\\Enums\\OrderStatus',
            'paymentmethod' => 'App\\Enums\\PaymentMethod',
            'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
            'orderfactory' => 'Database\\Factories\\OrderFactory',
            'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
            'model' => 'Illuminate\\Database\\Eloquent\\Model',
            'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            'carbon' => 'Illuminate\\Support\\Carbon',
            'logsactivity' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
            'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
          ),
           'className' => 'App\\Models\\Order',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => NULL,
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
      'b7b81d0d022bc0819603a028b3fed622' => 
      \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
         'namespace' => 'App\\Models',
         'uses' => 
        array (
          'orderchannel' => 'App\\Enums\\OrderChannel',
          'orderstatus' => 'App\\Enums\\OrderStatus',
          'paymentmethod' => 'App\\Enums\\PaymentMethod',
          'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
          'orderfactory' => 'Database\\Factories\\OrderFactory',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
          'carbon' => 'Illuminate\\Support\\Carbon',
          'logsactivity' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
          'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
        ),
         'className' => 'App\\Models\\Order',
         'functionName' => 'shippingAddress',
         'templatePhpDocNodes' => 
        array (
        ),
         'parent' => 
        \PHPStan\Analyser\IntermediaryNameScope::__set_state(array(
           'namespace' => 'App\\Models',
           'uses' => 
          array (
            'orderchannel' => 'App\\Enums\\OrderChannel',
            'orderstatus' => 'App\\Enums\\OrderStatus',
            'paymentmethod' => 'App\\Enums\\PaymentMethod',
            'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
            'orderfactory' => 'Database\\Factories\\OrderFactory',
            'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
            'model' => 'Illuminate\\Database\\Eloquent\\Model',
            'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            'carbon' => 'Illuminate\\Support\\Carbon',
            'logsactivity' => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
            'logoptions' => 'Spatie\\Activitylog\\Support\\LogOptions',
          ),
           'className' => 'App\\Models\\Order',
           'functionName' => NULL,
           'templatePhpDocNodes' => 
          array (
          ),
           'parent' => NULL,
           'typeAliasesMap' => 
          array (
          ),
           'bypassTypeAliases' => false,
           'constUses' => 
          array (
          ),
           'typeAliasClassName' => NULL,
           'traitData' => NULL,
        )),
         'typeAliasesMap' => 
        array (
        ),
         'bypassTypeAliases' => false,
         'constUses' => 
        array (
        ),
         'typeAliasClassName' => NULL,
         'traitData' => NULL,
      )),
    ),
    1 => 
    array (
      '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php' => '6df01a9d43551361dc29c6b042fed23e6f5785633e796bb71bab1a1f2a54b120',
      '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Concerns/BelongsToTenant.php' => '1d8048002c2a5eda30eca550a0aadd4c6d15304fe3deb41523e094157056479a',
      '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../laravel/framework/src/Illuminate/Database/Eloquent/Factories/HasFactory.php' => 'b6cb2b164e90168e80963a5549541f5f3188a3ec8cfd368bf3611bd94fbd46a7',
      '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../spatie/laravel-activitylog/src/Models/Concerns/LogsActivity.php' => 'be061002a1b850a1a210ed0ef3f26f3aac19b405fcfbe9525db27a5972ed7436',
    ),
  ),
));