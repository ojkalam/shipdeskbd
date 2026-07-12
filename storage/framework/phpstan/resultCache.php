<?php declare(strict_types = 1);

return [
	'lastFullAnalysisTime' => 1783822246,
	'meta' => array (
  'cacheVersion' => 'v13-packageDependencies',
  'phpstanVersion' => '2.2.5',
  'fnsr' => false,
  'metaExtensions' => 
  array (
  ),
  'phpVersion' => 80508,
  'projectConfig' => '{conditionalTags: {Larastan\\Larastan\\Rules\\NoEnvCallsOutsideOfConfigRule: {phpstan.rules.rule: %noEnvCallsOutsideOfConfig%}, Larastan\\Larastan\\Rules\\NoModelMakeRule: {phpstan.rules.rule: %noModelMake%}, Larastan\\Larastan\\Rules\\NoUnnecessaryCollectionCallRule: {phpstan.rules.rule: %noUnnecessaryCollectionCall%}, Larastan\\Larastan\\Rules\\NoUnnecessaryEnumerableToArrayCallsRule: {phpstan.rules.rule: %noUnnecessaryEnumerableToArrayCalls%}, Larastan\\Larastan\\Rules\\OctaneCompatibilityRule: {phpstan.rules.rule: %checkOctaneCompatibility%}, Larastan\\Larastan\\Rules\\UnusedViewsRule: {phpstan.rules.rule: %checkUnusedViews%}, Larastan\\Larastan\\Rules\\NoMissingTranslationsRule: {phpstan.rules.rule: %checkMissingTranslations%}, Larastan\\Larastan\\Rules\\ModelAppendsRule: {phpstan.rules.rule: %checkModelAppends%}, Larastan\\Larastan\\Rules\\NoPublicModelScopeAndAccessorRule: {phpstan.rules.rule: %checkModelMethodVisibility%}, Larastan\\Larastan\\Rules\\NoAuthFacadeInRequestScopeRule: {phpstan.rules.rule: %checkAuthCallsWhenInRequestScope%}, Larastan\\Larastan\\Rules\\NoAuthHelperInRequestScopeRule: {phpstan.rules.rule: %checkAuthCallsWhenInRequestScope%}, Larastan\\Larastan\\ReturnTypes\\Helpers\\EnvFunctionDynamicFunctionReturnTypeExtension: {phpstan.broker.dynamicFunctionReturnTypeExtension: %generalizeEnvReturnType%}, Larastan\\Larastan\\ReturnTypes\\Helpers\\ConfigFunctionDynamicFunctionReturnTypeExtension: {phpstan.broker.dynamicFunctionReturnTypeExtension: %checkConfigTypes%}, Larastan\\Larastan\\ReturnTypes\\ConfigRepositoryDynamicMethodReturnTypeExtension: {phpstan.broker.dynamicMethodReturnTypeExtension: %checkConfigTypes%}, Larastan\\Larastan\\ReturnTypes\\ConfigFacadeCollectionDynamicStaticMethodReturnTypeExtension: {phpstan.broker.dynamicStaticMethodReturnTypeExtension: %checkConfigTypes%}, Larastan\\Larastan\\Rules\\ConfigCollectionRule: {phpstan.rules.rule: %checkConfigTypes%}}, parameters: {universalObjectCratesClasses: [Illuminate\\Http\\Request, Illuminate\\Support\\Optional], earlyTerminatingFunctionCalls: [abort, dd], mixinExcludeClasses: [Eloquent], bootstrapFiles: [bootstrap.php], checkOctaneCompatibility: false, noEnvCallsOutsideOfConfig: true, noModelMake: true, noUnnecessaryCollectionCall: true, noUnnecessaryCollectionCallOnly: [], noUnnecessaryCollectionCallExcept: [], noUnnecessaryEnumerableToArrayCalls: false, squashedMigrationsPath: [], databaseMigrationsPath: [], disableMigrationScan: false, disableSchemaScan: false, configDirectories: [], viewDirectories: [], translationDirectories: [], checkModelProperties: false, checkUnusedViews: false, checkMissingTranslations: false, checkModelAppends: true, checkModelMethodVisibility: false, generalizeEnvReturnType: false, checkConfigTypes: false, checkAuthCallsWhenInRequestScope: false, parseModelCastsMethod: false, enableMigrationCache: false, level: 6, paths: [/Users/kalam/Allprojects/toloapps/shipdeskbd/app], tmpDir: /Users/kalam/Allprojects/toloapps/shipdeskbd/storage/framework/phpstan}, rules: [Larastan\\Larastan\\Rules\\UselessConstructs\\NoUselessWithFunctionCallsRule, Larastan\\Larastan\\Rules\\UselessConstructs\\NoUselessValueFunctionCallsRule, Larastan\\Larastan\\Rules\\DeferrableServiceProviderMissingProvidesRule, Larastan\\Larastan\\Rules\\ConsoleCommand\\UndefinedArgumentOrOptionRule], services: {{class: Larastan\\Larastan\\Methods\\RelationForwardsCallsExtension, tags: [phpstan.broker.methodsClassReflectionExtension]}, {class: Larastan\\Larastan\\Methods\\ModelForwardsCallsExtension, tags: [phpstan.broker.methodsClassReflectionExtension]}, {class: Larastan\\Larastan\\Methods\\EloquentBuilderForwardsCallsExtension, tags: [phpstan.broker.methodsClassReflectionExtension]}, {class: Larastan\\Larastan\\Methods\\HigherOrderTapProxyExtension, tags: [phpstan.broker.methodsClassReflectionExtension]}, {class: Larastan\\Larastan\\Methods\\HigherOrderCollectionProxyExtension, tags: [phpstan.broker.methodsClassReflectionExtension]}, {class: Larastan\\Larastan\\Methods\\StorageMethodsClassReflectionExtension, tags: [phpstan.broker.methodsClassReflectionExtension]}, {class: Larastan\\Larastan\\Methods\\ContractsMethodsExtension, tags: [phpstan.broker.methodsClassReflectionExtension]}, {class: Larastan\\Larastan\\Methods\\FacadesMethodsExtension, tags: [phpstan.broker.methodsClassReflectionExtension]}, {class: Larastan\\Larastan\\Methods\\ManagersMethodsExtension, tags: [phpstan.broker.methodsClassReflectionExtension]}, {class: Larastan\\Larastan\\Methods\\AuthsMethodsExtension, tags: [phpstan.broker.methodsClassReflectionExtension]}, {class: Larastan\\Larastan\\Methods\\ModelFactoryMethodsClassReflectionExtension, tags: [phpstan.broker.methodsClassReflectionExtension]}, {class: Larastan\\Larastan\\Methods\\RedirectResponseMethodsClassReflectionExtension, tags: [phpstan.broker.methodsClassReflectionExtension]}, {class: Larastan\\Larastan\\Methods\\MacroMethodsClassReflectionExtension, tags: [phpstan.broker.methodsClassReflectionExtension]}, {class: Larastan\\Larastan\\Methods\\ViewWithMethodsClassReflectionExtension, tags: [phpstan.broker.methodsClassReflectionExtension]}, {class: Larastan\\Larastan\\Properties\\ModelAccessorExtension, tags: [phpstan.broker.propertiesClassReflectionExtension]}, {class: Larastan\\Larastan\\Properties\\ModelPropertyExtension, tags: [phpstan.broker.propertiesClassReflectionExtension]}, {class: Larastan\\Larastan\\Properties\\HigherOrderCollectionProxyPropertyExtension, tags: [phpstan.broker.propertiesClassReflectionExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\HigherOrderTapProxyExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\ContainerArrayAccessDynamicMethodReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension], arguments: {className: Illuminate\\Contracts\\Container\\Container}}, {class: Larastan\\Larastan\\ReturnTypes\\ContainerArrayAccessDynamicMethodReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension], arguments: {className: Illuminate\\Container\\Container}}, {class: Larastan\\Larastan\\ReturnTypes\\ContainerArrayAccessDynamicMethodReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension], arguments: {className: Illuminate\\Foundation\\Application}}, {class: Larastan\\Larastan\\ReturnTypes\\ContainerArrayAccessDynamicMethodReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension], arguments: {className: Illuminate\\Contracts\\Foundation\\Application}}, {class: Larastan\\Larastan\\Properties\\ModelRelationsExtension, tags: [phpstan.broker.propertiesClassReflectionExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\ModelOnlyDynamicMethodReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\ModelFactoryDynamicStaticMethodReturnTypeExtension, tags: [phpstan.broker.dynamicStaticMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\ModelDynamicStaticMethodReturnTypeExtension, tags: [phpstan.broker.dynamicStaticMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\AppMakeDynamicReturnTypeExtension, tags: [phpstan.broker.dynamicStaticMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\AuthExtension, tags: [phpstan.broker.dynamicStaticMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\GuardDynamicStaticMethodReturnTypeExtension, tags: [phpstan.broker.dynamicStaticMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\AuthManagerExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\DateExtension, tags: [phpstan.broker.dynamicStaticMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\GuardExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\RequestFileExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\RequestRouteExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\RequestUserExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\EloquentBuilderExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\RelationCollectionExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\TestCaseExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\Support\\CollectionHelper}, {class: Larastan\\Larastan\\ReturnTypes\\Helpers\\AuthExtension, tags: [phpstan.broker.dynamicFunctionReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\Helpers\\CollectExtension, tags: [phpstan.broker.dynamicFunctionReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\Helpers\\NowAndTodayExtension, tags: [phpstan.broker.dynamicFunctionReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\Helpers\\ResponseExtension, tags: [phpstan.broker.dynamicFunctionReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\Helpers\\ValidatorExtension, tags: [phpstan.broker.dynamicFunctionReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\Helpers\\LiteralExtension, tags: [phpstan.broker.dynamicFunctionReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\CollectionFilterRejectDynamicReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\CollectionWhereNotNullDynamicReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\NewModelQueryDynamicMethodReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\FactoryDynamicMethodReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\Types\\AbortIfFunctionTypeSpecifyingExtension, tags: [phpstan.typeSpecifier.functionTypeSpecifyingExtension], arguments: {methodName: abort, negate: false}}, {class: Larastan\\Larastan\\Types\\AbortIfFunctionTypeSpecifyingExtension, tags: [phpstan.typeSpecifier.functionTypeSpecifyingExtension], arguments: {methodName: abort, negate: true}}, {class: Larastan\\Larastan\\Types\\AbortIfFunctionTypeSpecifyingExtension, tags: [phpstan.typeSpecifier.functionTypeSpecifyingExtension], arguments: {methodName: throw, negate: false}}, {class: Larastan\\Larastan\\Types\\AbortIfFunctionTypeSpecifyingExtension, tags: [phpstan.typeSpecifier.functionTypeSpecifyingExtension], arguments: {methodName: throw, negate: true}}, {class: Larastan\\Larastan\\ReturnTypes\\Helpers\\AppExtension, tags: [phpstan.broker.dynamicFunctionReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\Helpers\\ValueExtension, tags: [phpstan.broker.dynamicFunctionReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\Helpers\\StrExtension, tags: [phpstan.broker.dynamicFunctionReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\Helpers\\TapExtension, tags: [phpstan.broker.dynamicFunctionReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\StorageDynamicStaticMethodReturnTypeExtension, tags: [phpstan.broker.dynamicStaticMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\Types\\GenericEloquentCollectionTypeNodeResolverExtension, tags: [phpstan.phpDoc.typeNodeResolverExtension]}, {class: Larastan\\Larastan\\Types\\ViewStringTypeNodeResolverExtension, tags: [phpstan.phpDoc.typeNodeResolverExtension]}, {class: Larastan\\Larastan\\Rules\\OctaneCompatibilityRule}, {class: Larastan\\Larastan\\Rules\\NoEnvCallsOutsideOfConfigRule, arguments: {configDirectories: %configDirectories%}}, {class: Larastan\\Larastan\\Rules\\NoModelMakeRule}, {class: Larastan\\Larastan\\Rules\\NoUnnecessaryCollectionCallRule, arguments: {onlyMethods: %noUnnecessaryCollectionCallOnly%, excludeMethods: %noUnnecessaryCollectionCallExcept%}}, {class: Larastan\\Larastan\\Rules\\NoUnnecessaryEnumerableToArrayCallsRule}, {class: Larastan\\Larastan\\Rules\\ModelAppendsRule}, {class: Larastan\\Larastan\\Rules\\NoPublicModelScopeAndAccessorRule}, {class: Larastan\\Larastan\\Types\\GenericEloquentBuilderTypeNodeResolverExtension, tags: [phpstan.phpDoc.typeNodeResolverExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\AppEnvironmentReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension], arguments: {class: Illuminate\\Foundation\\Application}}, {class: Larastan\\Larastan\\ReturnTypes\\AppEnvironmentReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension], arguments: {class: Illuminate\\Contracts\\Foundation\\Application}}, {class: Larastan\\Larastan\\ReturnTypes\\AppFacadeEnvironmentReturnTypeExtension, tags: [phpstan.broker.dynamicStaticMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\Types\\ModelProperty\\ModelPropertyTypeNodeResolverExtension, tags: [phpstan.phpDoc.typeNodeResolverExtension], arguments: {active: %checkModelProperties%}}, {class: Larastan\\Larastan\\Types\\CollectionOf\\CollectionOfTypeNodeResolverExtension, tags: [phpstan.phpDoc.typeNodeResolverExtension]}, {class: Larastan\\Larastan\\Properties\\MigrationHelper, arguments: {databaseMigrationPath: %databaseMigrationsPath%, disableMigrationScan: %disableMigrationScan%, parser: @migrationsParser, reflectionProvider: @reflectionProvider}}, iamcalSqlParser: {class: Larastan\\Larastan\\SQL\\IamcalSqlParser, autowired: false}, sqlParserFactory: {class: Larastan\\Larastan\\SQL\\SqlParserFactory, arguments: {iamcalSqlParser: @iamcalSqlParser}}, sqlParser: {type: Larastan\\Larastan\\SQL\\SqlParser, factory: [@sqlParserFactory, create]}, {class: Larastan\\Larastan\\Properties\\SquashedMigrationHelper, arguments: {schemaPaths: %squashedMigrationsPath%, disableSchemaScan: %disableSchemaScan%}}, {class: Larastan\\Larastan\\Properties\\ModelCastHelper, arguments: {parser: @currentPhpVersionSimpleDirectParser, parseModelCastsMethod: %parseModelCastsMethod%}}, {class: Larastan\\Larastan\\Properties\\MigrationCache, arguments: {cacheDirectory: %tmpDir%, enabled: %enableMigrationCache%}}, {class: Larastan\\Larastan\\Properties\\ModelPropertyHelper}, {class: Larastan\\Larastan\\Rules\\ModelRuleHelper}, {class: Larastan\\Larastan\\Methods\\BuilderHelper, arguments: {checkProperties: %checkModelProperties%}}, {class: Larastan\\Larastan\\Rules\\RelationExistenceRule, tags: [phpstan.rules.rule]}, {class: Larastan\\Larastan\\Rules\\CheckDispatchArgumentTypesCompatibleWithClassConstructorRule, arguments: {dispatchableClass: Illuminate\\Foundation\\Bus\\Dispatchable}, tags: [phpstan.rules.rule]}, {class: Larastan\\Larastan\\Rules\\CheckDispatchArgumentTypesCompatibleWithClassConstructorRule, arguments: {dispatchableClass: Illuminate\\Foundation\\Events\\Dispatchable}, tags: [phpstan.rules.rule]}, {class: Larastan\\Larastan\\Properties\\Schema\\MySqlDataTypeToPhpTypeConverter}, {class: Larastan\\Larastan\\LarastanStubFilesExtension, tags: [phpstan.stubFilesExtension]}, {class: Larastan\\Larastan\\Rules\\UnusedViewsRule}, {class: Larastan\\Larastan\\Collectors\\UsedViewFunctionCollector, tags: [phpstan.collector]}, {class: Larastan\\Larastan\\Collectors\\UsedEmailViewCollector, tags: [phpstan.collector]}, {class: Larastan\\Larastan\\Collectors\\UsedViewMakeCollector, tags: [phpstan.collector]}, {class: Larastan\\Larastan\\Collectors\\UsedViewFacadeMakeCollector, tags: [phpstan.collector]}, {class: Larastan\\Larastan\\Collectors\\UsedRouteFacadeViewCollector, tags: [phpstan.collector]}, {class: Larastan\\Larastan\\Collectors\\UsedViewInAnotherViewCollector}, {class: Larastan\\Larastan\\Support\\ViewFileHelper, arguments: {viewDirectories: %viewDirectories%}}, {class: Larastan\\Larastan\\Support\\ViewParser, arguments: {parser: @currentPhpVersionSimpleDirectParser}}, {class: Larastan\\Larastan\\Rules\\NoMissingTranslationsRule, arguments: {translationDirectories: %translationDirectories%}}, {class: Larastan\\Larastan\\Collectors\\UsedTranslationFunctionCollector, tags: [phpstan.collector]}, {class: Larastan\\Larastan\\Collectors\\UsedTranslationTranslatorCollector, tags: [phpstan.collector]}, {class: Larastan\\Larastan\\Collectors\\UsedTranslationFacadeCollector, tags: [phpstan.collector]}, {class: Larastan\\Larastan\\Collectors\\UsedTranslationViewCollector}, {class: Larastan\\Larastan\\ReturnTypes\\ApplicationMakeDynamicReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\ContainerMakeDynamicReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\ConsoleCommand\\ArgumentDynamicReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\ConsoleCommand\\HasArgumentDynamicReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\ConsoleCommand\\OptionDynamicReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\ConsoleCommand\\HasOptionDynamicReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\TranslatorGetReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\LangGetReturnTypeExtension, tags: [phpstan.broker.dynamicStaticMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\TransHelperReturnTypeExtension, tags: [phpstan.broker.dynamicFunctionReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\DoubleUnderscoreHelperReturnTypeExtension, tags: [phpstan.broker.dynamicFunctionReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\AppMakeHelper}, {class: Larastan\\Larastan\\Internal\\ConsoleApplicationResolver}, {class: Larastan\\Larastan\\Internal\\ConsoleApplicationHelper}, {class: Larastan\\Larastan\\Support\\HigherOrderCollectionProxyHelper}, {class: Larastan\\Larastan\\ReturnTypes\\Helpers\\ConfigFunctionDynamicFunctionReturnTypeExtension}, {class: Larastan\\Larastan\\ReturnTypes\\ConfigRepositoryDynamicMethodReturnTypeExtension}, {class: Larastan\\Larastan\\ReturnTypes\\ConfigFacadeCollectionDynamicStaticMethodReturnTypeExtension}, {class: Larastan\\Larastan\\Support\\ConfigParser, arguments: {parser: @currentPhpVersionSimpleDirectParser, configPaths: %configDirectories%, treatPhpDocTypesAsCertain: %treatPhpDocTypesAsCertain%}}, {class: Larastan\\Larastan\\Internal\\ConfigHelper}, {class: Larastan\\Larastan\\ReturnTypes\\Helpers\\EnvFunctionDynamicFunctionReturnTypeExtension}, {class: Larastan\\Larastan\\ReturnTypes\\FormRequestSafeDynamicMethodReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\ReturnTypes\\EloquentCollectionMapDynamicReturnTypeExtension, tags: [phpstan.broker.dynamicMethodReturnTypeExtension]}, {class: Larastan\\Larastan\\Rules\\NoAuthFacadeInRequestScopeRule}, {class: Larastan\\Larastan\\Rules\\NoAuthHelperInRequestScopeRule}, {class: Larastan\\Larastan\\Rules\\ConfigCollectionRule}, {class: Illuminate\\Filesystem\\Filesystem, autowired: self}, migrationsParser: {class: PHPStan\\Parser\\CachedParser, arguments: {originalParser: @currentPhpVersionSimpleDirectParser, cachedNodesByStringCountMax: %cache.nodesByStringCountMax%}, autowired: false}}}',
  'analysedPaths' => 
  array (
    0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app',
  ),
  'scannedFiles' => 
  array (
  ),
  'composerLocks' => 
  array (
    '/Users/kalam/Allprojects/toloapps/shipdeskbd/composer.lock' => '35dbeac5fe9c294de832e030b53e7d4fc3fb2cc0b14d664c3536b3a2f3f27c16',
  ),
  'composerInstalled' => 
  array (
    '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/installed.php' => 
    array (
      'versions' => 
      array (
        'barryvdh/laravel-dompdf' => 
        array (
          'pretty_version' => 'v3.1.2',
          'version' => '3.1.2.0',
          'reference' => 'ee3b72b19ccdf57d0243116ecb2b90261344dedc',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../barryvdh/laravel-dompdf',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'brianium/paratest' => 
        array (
          'pretty_version' => 'v7.20.0',
          'version' => '7.20.0.0',
          'reference' => '81c80677c9ec0ed4ef16b246167f11dec81a6e3d',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../brianium/paratest',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'brick/math' => 
        array (
          'pretty_version' => '0.18.0',
          'version' => '0.18.0.0',
          'reference' => '82944324d1c1bdb2c2618e89978d4e2ad78d69ad',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../brick/math',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'carbonphp/carbon-doctrine-types' => 
        array (
          'pretty_version' => '3.2.0',
          'version' => '3.2.0.0',
          'reference' => '18ba5ddfec8976260ead6e866180bd5d2f71aa1d',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../carbonphp/carbon-doctrine-types',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'composer/pcre' => 
        array (
          'pretty_version' => '3.4.0',
          'version' => '3.4.0.0',
          'reference' => 'd5a341b3fb61f3001970940afb1d332968a183ed',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/./pcre',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'composer/xdebug-handler' => 
        array (
          'pretty_version' => '3.0.5',
          'version' => '3.0.5.0',
          'reference' => '6c1925561632e83d60a44492e0b344cf48ab85ef',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/./xdebug-handler',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'cordoval/hamcrest-php' => 
        array (
          'dev_requirement' => true,
          'replaced' => 
          array (
            0 => '*',
          ),
        ),
        'davedevelopment/hamcrest-php' => 
        array (
          'dev_requirement' => true,
          'replaced' => 
          array (
            0 => '*',
          ),
        ),
        'dflydev/dot-access-data' => 
        array (
          'pretty_version' => 'v3.0.3',
          'version' => '3.0.3.0',
          'reference' => 'a23a2bf4f31d3518f3ecb38660c95715dfead60f',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../dflydev/dot-access-data',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'doctrine/deprecations' => 
        array (
          'pretty_version' => '1.1.6',
          'version' => '1.1.6.0',
          'reference' => 'd4fe3e6fd9bb9e72557a19674f44d8ac7db4c6ca',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../doctrine/deprecations',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'doctrine/inflector' => 
        array (
          'pretty_version' => '2.1.0',
          'version' => '2.1.0.0',
          'reference' => '6d6c96277ea252fc1304627204c3d5e6e15faa3b',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../doctrine/inflector',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'doctrine/lexer' => 
        array (
          'pretty_version' => '3.0.1',
          'version' => '3.0.1.0',
          'reference' => '31ad66abc0fc9e1a1f2d9bc6a42668d2fbbcd6dd',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../doctrine/lexer',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'dompdf/dompdf' => 
        array (
          'pretty_version' => 'v3.1.5',
          'version' => '3.1.5.0',
          'reference' => 'f11ead23a8a76d0ff9bbc6c7c8fd7e05ca328496',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../dompdf/dompdf',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'dompdf/php-font-lib' => 
        array (
          'pretty_version' => '1.0.2',
          'version' => '1.0.2.0',
          'reference' => 'a6e9a688a2a80016ac080b97be73d3e10c444c9a',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../dompdf/php-font-lib',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'dompdf/php-svg-lib' => 
        array (
          'pretty_version' => '1.0.2',
          'version' => '1.0.2.0',
          'reference' => '8259ffb930817e72b1ff1caef5d226501f3dfeb1',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../dompdf/php-svg-lib',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'dragonmantank/cron-expression' => 
        array (
          'pretty_version' => 'v3.6.0',
          'version' => '3.6.0.0',
          'reference' => 'd61a8a9604ec1f8c3d150d09db6ce98b32675013',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../dragonmantank/cron-expression',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'egulias/email-validator' => 
        array (
          'pretty_version' => '4.0.4',
          'version' => '4.0.4.0',
          'reference' => 'd42c8731f0624ad6bdc8d3e5e9a4524f68801cfa',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../egulias/email-validator',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'fakerphp/faker' => 
        array (
          'pretty_version' => 'v1.24.1',
          'version' => '1.24.1.0',
          'reference' => 'e0ee18eb1e6dc3cda3ce9fd97e5a0689a88a64b5',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../fakerphp/faker',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'fidry/cpu-core-counter' => 
        array (
          'pretty_version' => '1.3.0',
          'version' => '1.3.0.0',
          'reference' => 'db9508f7b1474469d9d3c53b86f817e344732678',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../fidry/cpu-core-counter',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'filp/whoops' => 
        array (
          'pretty_version' => '2.18.4',
          'version' => '2.18.4.0',
          'reference' => 'd2102955e48b9fd9ab24280a7ad12ed552752c4d',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../filp/whoops',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'fruitcake/php-cors' => 
        array (
          'pretty_version' => 'v1.4.0',
          'version' => '1.4.0.0',
          'reference' => '38aaa6c3fd4c157ffe2a4d10aa8b9b16ba8de379',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../fruitcake/php-cors',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'graham-campbell/result-type' => 
        array (
          'pretty_version' => 'v1.1.4',
          'version' => '1.1.4.0',
          'reference' => 'e01f4a821471308ba86aa202fed6698b6b695e3b',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../graham-campbell/result-type',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'guzzlehttp/guzzle' => 
        array (
          'pretty_version' => '7.14.0',
          'version' => '7.14.0.0',
          'reference' => 'aef242412e13128b5049864867bb49fc37dd39de',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../guzzlehttp/guzzle',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'guzzlehttp/promises' => 
        array (
          'pretty_version' => '2.5.1',
          'version' => '2.5.1.0',
          'reference' => '9ad1e4fc607446a055b95870c7f668e93b5cff29',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../guzzlehttp/promises',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'guzzlehttp/psr7' => 
        array (
          'pretty_version' => '2.12.4',
          'version' => '2.12.4.0',
          'reference' => '51e27f9e2b332ab3e72f4520d5ff4f3c68c3577c',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../guzzlehttp/psr7',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'guzzlehttp/uri-template' => 
        array (
          'pretty_version' => 'v1.0.9',
          'version' => '1.0.9.0',
          'reference' => 'd7580af6d3f8384325d9cd3e99b21c3ed1848176',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../guzzlehttp/uri-template',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'hamcrest/hamcrest-php' => 
        array (
          'pretty_version' => 'v2.1.1',
          'version' => '2.1.1.0',
          'reference' => 'f8b1c0173b22fa6ec77a81fe63e5b01eba7e6487',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../hamcrest/hamcrest-php',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'iamcal/sql-parser' => 
        array (
          'pretty_version' => 'v0.7',
          'version' => '0.7.0.0',
          'reference' => '610392f38de49a44dab08dc1659960a29874c4b8',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../iamcal/sql-parser',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'illuminate/auth' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/broadcasting' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/bus' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/cache' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/collections' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/concurrency' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/conditionable' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/config' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/console' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/container' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/contracts' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/cookie' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/database' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/encryption' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/events' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/filesystem' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/hashing' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/http' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/json-schema' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/log' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/macroable' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/mail' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/notifications' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/pagination' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/pipeline' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/process' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/queue' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/redis' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/reflection' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/routing' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/session' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/support' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/testing' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/translation' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/validation' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'illuminate/view' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => 'v13.19.0',
          ),
        ),
        'jean85/pretty-package-versions' => 
        array (
          'pretty_version' => '2.1.1',
          'version' => '2.1.1.0',
          'reference' => '4d7aa5dab42e2a76d99559706022885de0e18e1a',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../jean85/pretty-package-versions',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'kodova/hamcrest-php' => 
        array (
          'dev_requirement' => true,
          'replaced' => 
          array (
            0 => '*',
          ),
        ),
        'larastan/larastan' => 
        array (
          'pretty_version' => 'v3.10.0',
          'version' => '3.10.0.0',
          'reference' => '2970f83398154178a739609c244577267c7ee8eb',
          'type' => 'phpstan-extension',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../larastan/larastan',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'laravel/agent-detector' => 
        array (
          'pretty_version' => 'v2.0.2',
          'version' => '2.0.2.0',
          'reference' => '90694b9256099591cf9e55d08c18ba7a00bf099f',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../laravel/agent-detector',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'laravel/breeze' => 
        array (
          'pretty_version' => 'v2.4.2',
          'version' => '2.4.2.0',
          'reference' => '4f20e7b2cc8d25daa85d8647241a89c8e0930305',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../laravel/breeze',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'laravel/framework' => 
        array (
          'pretty_version' => 'v13.19.0',
          'version' => '13.19.0.0',
          'reference' => '514502b38e11bd676ecf83b271c9452cc7500f16',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../laravel/framework',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'laravel/horizon' => 
        array (
          'pretty_version' => 'v5.47.2',
          'version' => '5.47.2.0',
          'reference' => 'a6ac142293ad02db4d7cccb961dd32f56ef1462d',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../laravel/horizon',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'laravel/pail' => 
        array (
          'pretty_version' => 'v1.2.7',
          'version' => '1.2.7.0',
          'reference' => '2f7d27dada8effc48b8c424445a69cca7007daaa',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../laravel/pail',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'laravel/pao' => 
        array (
          'pretty_version' => 'v1.1.2',
          'version' => '1.1.2.0',
          'reference' => '41b3c61ebeddce52a446afe6d21e0b02983fb2f6',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../laravel/pao',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'laravel/pint' => 
        array (
          'pretty_version' => 'v1.29.3',
          'version' => '1.29.3.0',
          'reference' => 'da1d1111a6aa2e082d2a388b194afe1ba0a05d14',
          'type' => 'project',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../laravel/pint',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'laravel/prompts' => 
        array (
          'pretty_version' => 'v0.3.21',
          'version' => '0.3.21.0',
          'reference' => '7753c65c281c2550c7c183f14e18062073b7d821',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../laravel/prompts',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'laravel/sentinel' => 
        array (
          'pretty_version' => 'v1.1.0',
          'version' => '1.1.0.0',
          'reference' => '972d9885d9d14312a118e9565c4e6ecc5e751ea1',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../laravel/sentinel',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'laravel/serializable-closure' => 
        array (
          'pretty_version' => 'v2.0.13',
          'version' => '2.0.13.0',
          'reference' => 'b566ee0dd251f3c4078bed003a7ce015f5ea6dce',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../laravel/serializable-closure',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'laravel/tinker' => 
        array (
          'pretty_version' => 'v3.0.2',
          'version' => '3.0.2.0',
          'reference' => '4faba77764bd33411735936acdf30446d058c78b',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../laravel/tinker',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'league/commonmark' => 
        array (
          'pretty_version' => '2.8.2',
          'version' => '2.8.2.0',
          'reference' => '59fb075d2101740c337c7216e3f32b36c204218b',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../league/commonmark',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'league/config' => 
        array (
          'pretty_version' => 'v1.2.0',
          'version' => '1.2.0.0',
          'reference' => '754b3604fb2984c71f4af4a9cbe7b57f346ec1f3',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../league/config',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'league/flysystem' => 
        array (
          'pretty_version' => '3.35.2',
          'version' => '3.35.2.0',
          'reference' => 'b277b5dc3d56650b68904117124e79c851e12376',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../league/flysystem',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'league/flysystem-local' => 
        array (
          'pretty_version' => '3.31.0',
          'version' => '3.31.0.0',
          'reference' => '2f669db18a4c20c755c2bb7d3a7b0b2340488079',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../league/flysystem-local',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'league/mime-type-detection' => 
        array (
          'pretty_version' => '1.17.0',
          'version' => '1.17.0.0',
          'reference' => 'f5f47eff7c48ed1003069a2ca67f316fb4021c76',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../league/mime-type-detection',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'league/uri' => 
        array (
          'pretty_version' => '7.8.1',
          'version' => '7.8.1.0',
          'reference' => '08cf38e3924d4f56238125547b5720496fac8fd4',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../league/uri',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'league/uri-interfaces' => 
        array (
          'pretty_version' => '7.8.1',
          'version' => '7.8.1.0',
          'reference' => '85d5c77c5d6d3af6c54db4a78246364908f3c928',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../league/uri-interfaces',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'masterminds/html5' => 
        array (
          'pretty_version' => '2.10.1',
          'version' => '2.10.1.0',
          'reference' => 'fd5018f6815fff903946d0564977b44ce8010e29',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../masterminds/html5',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'mockery/mockery' => 
        array (
          'pretty_version' => '1.6.12',
          'version' => '1.6.12.0',
          'reference' => '1f4efdd7d3beafe9807b08156dfcb176d18f1699',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../mockery/mockery',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'monolog/monolog' => 
        array (
          'pretty_version' => '3.10.0',
          'version' => '3.10.0.0',
          'reference' => 'b321dd6749f0bf7189444158a3ce785cc16d69b0',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../monolog/monolog',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'mtdowling/cron-expression' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => '^1.0',
          ),
        ),
        'myclabs/deep-copy' => 
        array (
          'pretty_version' => '1.13.4',
          'version' => '1.13.4.0',
          'reference' => '07d290f0c47959fd5eed98c95ee5602db07e0b6a',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../myclabs/deep-copy',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'nesbot/carbon' => 
        array (
          'pretty_version' => '3.13.1',
          'version' => '3.13.1.0',
          'reference' => '2937ad3d1d2c506fd2bc97d571438a95641f44e2',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../nesbot/carbon',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'nette/schema' => 
        array (
          'pretty_version' => 'v1.3.5',
          'version' => '1.3.5.0',
          'reference' => 'f0ab1a3cda782dbc5da270d28545236aa80c4002',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../nette/schema',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'nette/utils' => 
        array (
          'pretty_version' => 'v4.1.4',
          'version' => '4.1.4.0',
          'reference' => '7da6c396d7ebe142bc857c20479d5e70a5e1aac7',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../nette/utils',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'nikic/php-parser' => 
        array (
          'pretty_version' => 'v5.8.0',
          'version' => '5.8.0.0',
          'reference' => '044a6a392ff8ad0d61f14370a5fbbd0a0107152f',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../nikic/php-parser',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'nunomaduro/collision' => 
        array (
          'pretty_version' => 'v8.9.4',
          'version' => '8.9.4.0',
          'reference' => '716af8f95a470e9094cfca09ed897b023be191a5',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../nunomaduro/collision',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'nunomaduro/termwind' => 
        array (
          'pretty_version' => 'v2.4.0',
          'version' => '2.4.0.0',
          'reference' => '712a31b768f5daea284c2169a7d227031001b9a8',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../nunomaduro/termwind',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'pestphp/pest' => 
        array (
          'pretty_version' => 'v4.7.5',
          'version' => '4.7.5.0',
          'reference' => '5dc49a71d63602a9b98fed0f2017c4679ef9f8e0',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../pestphp/pest',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'pestphp/pest-plugin' => 
        array (
          'pretty_version' => 'v4.0.0',
          'version' => '4.0.0.0',
          'reference' => '9d4b93d7f73d3f9c3189bb22c220fef271cdf568',
          'type' => 'composer-plugin',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../pestphp/pest-plugin',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'pestphp/pest-plugin-arch' => 
        array (
          'pretty_version' => 'v4.0.2',
          'version' => '4.0.2.0',
          'reference' => '3fb0d02a91b9da504b139dc7ab2a31efb7c3215c',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../pestphp/pest-plugin-arch',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'pestphp/pest-plugin-laravel' => 
        array (
          'pretty_version' => 'v4.1.0',
          'version' => '4.1.0.0',
          'reference' => '3057a36669ff11416cc0dc2b521b3aec58c488d0',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../pestphp/pest-plugin-laravel',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'pestphp/pest-plugin-mutate' => 
        array (
          'pretty_version' => 'v4.0.1',
          'version' => '4.0.1.0',
          'reference' => 'd9b32b60b2385e1688a68cc227594738ec26d96c',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../pestphp/pest-plugin-mutate',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'pestphp/pest-plugin-profanity' => 
        array (
          'pretty_version' => 'v4.2.1',
          'version' => '4.2.1.0',
          'reference' => '343cfa6f3564b7e35df0ebb77b7fa97039f72b27',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../pestphp/pest-plugin-profanity',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'phar-io/manifest' => 
        array (
          'pretty_version' => '2.0.4',
          'version' => '2.0.4.0',
          'reference' => '54750ef60c58e43759730615a392c31c80e23176',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../phar-io/manifest',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'phar-io/version' => 
        array (
          'pretty_version' => '3.2.1',
          'version' => '3.2.1.0',
          'reference' => '4f7fd7836c6f332bb2933569e566a0d6c4cbed74',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../phar-io/version',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'phpdocumentor/reflection-common' => 
        array (
          'pretty_version' => '2.2.0',
          'version' => '2.2.0.0',
          'reference' => '1d01c49d4ed62f25aa84a747ad35d5a16924662b',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../phpdocumentor/reflection-common',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'phpdocumentor/reflection-docblock' => 
        array (
          'pretty_version' => '6.0.3',
          'version' => '6.0.3.0',
          'reference' => '7bae67520aa9f5ecc506d646810bd40d9da54582',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../phpdocumentor/reflection-docblock',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'phpdocumentor/type-resolver' => 
        array (
          'pretty_version' => '2.0.0',
          'version' => '2.0.0.0',
          'reference' => '327a05bbee54120d4786a0dc67aad30226ad4cf9',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../phpdocumentor/type-resolver',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'phpoption/phpoption' => 
        array (
          'pretty_version' => '1.9.5',
          'version' => '1.9.5.0',
          'reference' => '75365b91986c2405cf5e1e012c5595cd487a98be',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../phpoption/phpoption',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'phpstan/phpdoc-parser' => 
        array (
          'pretty_version' => '2.3.3',
          'version' => '2.3.3.0',
          'reference' => 'fb19eedd2bb67ff8cf7a5502ad329e701d6398a3',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../phpstan/phpdoc-parser',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'phpstan/phpstan' => 
        array (
          'pretty_version' => '2.2.5',
          'version' => '2.2.5.0',
          'reference' => '909c1e5fef7989ac0d0c1c5c42e32a5c4f6198a0',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../phpstan/phpstan',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'phpunit/php-code-coverage' => 
        array (
          'pretty_version' => '12.5.7',
          'version' => '12.5.7.0',
          'reference' => '186dab580576598076de6818596d12b61801880e',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../phpunit/php-code-coverage',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'phpunit/php-file-iterator' => 
        array (
          'pretty_version' => '6.0.1',
          'version' => '6.0.1.0',
          'reference' => '3d1cd096ef6bea4bf2762ba586e35dbd317cbfd5',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../phpunit/php-file-iterator',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'phpunit/php-invoker' => 
        array (
          'pretty_version' => '6.0.0',
          'version' => '6.0.0.0',
          'reference' => '12b54e689b07a25a9b41e57736dfab6ec9ae5406',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../phpunit/php-invoker',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'phpunit/php-text-template' => 
        array (
          'pretty_version' => '5.0.0',
          'version' => '5.0.0.0',
          'reference' => 'e1367a453f0eda562eedb4f659e13aa900d66c53',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../phpunit/php-text-template',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'phpunit/php-timer' => 
        array (
          'pretty_version' => '8.0.0',
          'version' => '8.0.0.0',
          'reference' => 'f258ce36aa457f3aa3339f9ed4c81fc66dc8c2cc',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../phpunit/php-timer',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'phpunit/phpunit' => 
        array (
          'pretty_version' => '12.5.30',
          'version' => '12.5.30.0',
          'reference' => '900400a5b616d6fb306f9549f6da33ba615d3fbb',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../phpunit/phpunit',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'predis/predis' => 
        array (
          'pretty_version' => 'v3.5.1',
          'version' => '3.5.1.0',
          'reference' => '5c996db191ee2d9bafe651f454b1fca16754271b',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../predis/predis',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'psr/clock' => 
        array (
          'pretty_version' => '1.0.0',
          'version' => '1.0.0.0',
          'reference' => 'e41a24703d4560fd0acb709162f73b8adfc3aa0d',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../psr/clock',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'psr/clock-implementation' => 
        array (
          'dev_requirement' => false,
          'provided' => 
          array (
            0 => '1.0',
          ),
        ),
        'psr/container' => 
        array (
          'pretty_version' => '2.0.2',
          'version' => '2.0.2.0',
          'reference' => 'c71ecc56dfe541dbd90c5360474fbc405f8d5963',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../psr/container',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'psr/container-implementation' => 
        array (
          'dev_requirement' => false,
          'provided' => 
          array (
            0 => '1.1 || 2.0',
          ),
        ),
        'psr/event-dispatcher' => 
        array (
          'pretty_version' => '1.0.0',
          'version' => '1.0.0.0',
          'reference' => 'dbefd12671e8a14ec7f180cab83036ed26714bb0',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../psr/event-dispatcher',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'psr/event-dispatcher-implementation' => 
        array (
          'dev_requirement' => false,
          'provided' => 
          array (
            0 => '1.0',
          ),
        ),
        'psr/http-client' => 
        array (
          'pretty_version' => '1.0.3',
          'version' => '1.0.3.0',
          'reference' => 'bb5906edc1c324c9a05aa0873d40117941e5fa90',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../psr/http-client',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'psr/http-client-implementation' => 
        array (
          'dev_requirement' => false,
          'provided' => 
          array (
            0 => '1.0',
          ),
        ),
        'psr/http-factory' => 
        array (
          'pretty_version' => '1.1.0',
          'version' => '1.1.0.0',
          'reference' => '2b4765fddfe3b508ac62f829e852b1501d3f6e8a',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../psr/http-factory',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'psr/http-factory-implementation' => 
        array (
          'dev_requirement' => false,
          'provided' => 
          array (
            0 => '1.0',
          ),
        ),
        'psr/http-message' => 
        array (
          'pretty_version' => '2.0',
          'version' => '2.0.0.0',
          'reference' => '402d35bcb92c70c026d1a6a9883f06b2ead23d71',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../psr/http-message',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'psr/http-message-implementation' => 
        array (
          'dev_requirement' => false,
          'provided' => 
          array (
            0 => '1.0',
          ),
        ),
        'psr/log' => 
        array (
          'pretty_version' => '3.0.2',
          'version' => '3.0.2.0',
          'reference' => 'f16e1d5863e37f8d8c2a01719f5b34baa2b714d3',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../psr/log',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'psr/log-implementation' => 
        array (
          'dev_requirement' => false,
          'provided' => 
          array (
            0 => '1.0 || 2.0 || 3.0',
            1 => '1.0|2.0|3.0',
            2 => '3.0.0',
          ),
        ),
        'psr/simple-cache' => 
        array (
          'pretty_version' => '3.0.0',
          'version' => '3.0.0.0',
          'reference' => '764e0b3939f5ca87cb904f570ef9be2d78a07865',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../psr/simple-cache',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'psr/simple-cache-implementation' => 
        array (
          'dev_requirement' => false,
          'provided' => 
          array (
            0 => '1.0 || 2.0 || 3.0',
          ),
        ),
        'psy/psysh' => 
        array (
          'pretty_version' => 'v0.12.24',
          'version' => '0.12.24.0',
          'reference' => 'ca0fdcf8a7617afa3adfdf1b5fef573dffb69ca1',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../psy/psysh',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'ralouphie/getallheaders' => 
        array (
          'pretty_version' => '3.0.3',
          'version' => '3.0.3.0',
          'reference' => '120b605dfeb996808c31b6477290a714d356e822',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../ralouphie/getallheaders',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'ramsey/collection' => 
        array (
          'pretty_version' => '2.1.1',
          'version' => '2.1.1.0',
          'reference' => '344572933ad0181accbf4ba763e85a0306a8c5e2',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../ramsey/collection',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'ramsey/uuid' => 
        array (
          'pretty_version' => '4.9.3',
          'version' => '4.9.3.0',
          'reference' => '1df15849d00943a67d677dc9cfd80795f038c9f8',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../ramsey/uuid',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'rhumsaa/uuid' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => '4.9.3',
          ),
        ),
        'sabberworm/php-css-parser' => 
        array (
          'pretty_version' => 'v9.4.0',
          'version' => '9.4.0.0',
          'reference' => 'fd3bf9fb173e0df649bc4e3e0d088a1b2417c08f',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../sabberworm/php-css-parser',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'sebastian/cli-parser' => 
        array (
          'pretty_version' => '4.2.1',
          'version' => '4.2.1.0',
          'reference' => '7d05781b13f7dec9043a629a21d086ed74582a15',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../sebastian/cli-parser',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'sebastian/comparator' => 
        array (
          'pretty_version' => '7.1.8',
          'version' => '7.1.8.0',
          'reference' => '7c65c1e79836812819705b473a90c12399542485',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../sebastian/comparator',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'sebastian/complexity' => 
        array (
          'pretty_version' => '5.0.0',
          'version' => '5.0.0.0',
          'reference' => 'bad4316aba5303d0221f43f8cee37eb58d384bbb',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../sebastian/complexity',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'sebastian/diff' => 
        array (
          'pretty_version' => '7.0.0',
          'version' => '7.0.0.0',
          'reference' => '7ab1ea946c012266ca32390913653d844ecd085f',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../sebastian/diff',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'sebastian/environment' => 
        array (
          'pretty_version' => '8.1.2',
          'version' => '8.1.2.0',
          'reference' => '9d32c685773823b1983e256ae4ecd48a10d6e439',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../sebastian/environment',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'sebastian/exporter' => 
        array (
          'pretty_version' => '7.0.3',
          'version' => '7.0.3.0',
          'reference' => 'c5e21b5de653ce0a769fb36f5cdfcb5e7a32cf23',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../sebastian/exporter',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'sebastian/global-state' => 
        array (
          'pretty_version' => '8.0.3',
          'version' => '8.0.3.0',
          'reference' => 'b164d3274d6537ab462591c5755f76a8f5b1aae9',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../sebastian/global-state',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'sebastian/lines-of-code' => 
        array (
          'pretty_version' => '4.0.1',
          'version' => '4.0.1.0',
          'reference' => 'd543b8ef219dcd8da262cbb958639a96bedba10e',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../sebastian/lines-of-code',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'sebastian/object-enumerator' => 
        array (
          'pretty_version' => '7.0.0',
          'version' => '7.0.0.0',
          'reference' => '1effe8e9b8e068e9ae228e542d5d11b5d16db894',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../sebastian/object-enumerator',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'sebastian/object-reflector' => 
        array (
          'pretty_version' => '5.0.0',
          'version' => '5.0.0.0',
          'reference' => '4bfa827c969c98be1e527abd576533293c634f6a',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../sebastian/object-reflector',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'sebastian/recursion-context' => 
        array (
          'pretty_version' => '7.0.1',
          'version' => '7.0.1.0',
          'reference' => '0b01998a7d5b1f122911a66bebcb8d46f0c82d8c',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../sebastian/recursion-context',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'sebastian/type' => 
        array (
          'pretty_version' => '6.0.4',
          'version' => '6.0.4.0',
          'reference' => '82ff822c2edc46724be9f7411d3163021f602773',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../sebastian/type',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'sebastian/version' => 
        array (
          'pretty_version' => '6.0.0',
          'version' => '6.0.0.0',
          'reference' => '3e6ccf7657d4f0a59200564b08cead899313b53c',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../sebastian/version',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'spatie/laravel-activitylog' => 
        array (
          'pretty_version' => '5.0.0',
          'version' => '5.0.0.0',
          'reference' => '0e00fe74fd071cc572a045459f6d4c9de33130bd',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../spatie/laravel-activitylog',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'spatie/laravel-package-tools' => 
        array (
          'pretty_version' => '1.93.1',
          'version' => '1.93.1.0',
          'reference' => 'd5552849801f2642aea710557463234b59ef65eb',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../spatie/laravel-package-tools',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'spatie/laravel-permission' => 
        array (
          'pretty_version' => '8.3.0',
          'version' => '8.3.0.0',
          'reference' => '60e8ed5b2fbf043c2264433fc2680c76b8b66aa6',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../spatie/laravel-permission',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'spatie/once' => 
        array (
          'dev_requirement' => false,
          'replaced' => 
          array (
            0 => '*',
          ),
        ),
        'staabm/side-effects-detector' => 
        array (
          'pretty_version' => '1.0.5',
          'version' => '1.0.5.0',
          'reference' => 'd8334211a140ce329c13726d4a715adbddd0a163',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../staabm/side-effects-detector',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'symfony/clock' => 
        array (
          'pretty_version' => 'v8.1.0',
          'version' => '8.1.0.0',
          'reference' => '701ef4de9705d6c32292ebee5e8044094a09fbf6',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/clock',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/console' => 
        array (
          'pretty_version' => 'v8.1.1',
          'version' => '8.1.1.0',
          'reference' => 'b711a8ab808b6c074c6b8caef70d0fd8d6b6d07d',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/console',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/css-selector' => 
        array (
          'pretty_version' => 'v8.1.0',
          'version' => '8.1.0.0',
          'reference' => 'dc0e2be45c9b5588c82414f02ac574b4b986abcd',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/css-selector',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/deprecation-contracts' => 
        array (
          'pretty_version' => 'v3.7.1',
          'version' => '3.7.1.0',
          'reference' => 'f3202fa1b5097b0af062dc978b32ecf63404e31d',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/deprecation-contracts',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/error-handler' => 
        array (
          'pretty_version' => 'v8.1.0',
          'version' => '8.1.0.0',
          'reference' => 'd8aeb1abd3fef84795567850d3a567bdb5945ee5',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/error-handler',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/event-dispatcher' => 
        array (
          'pretty_version' => 'v8.1.1',
          'version' => '8.1.1.0',
          'reference' => 'abd6c11dc468725d1627302ad10f6cd486e9e3d0',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/event-dispatcher',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/event-dispatcher-contracts' => 
        array (
          'pretty_version' => 'v3.7.1',
          'version' => '3.7.1.0',
          'reference' => 'c7de7a00ffb67842132da02ea92988a39ccd9f4e',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/event-dispatcher-contracts',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/event-dispatcher-implementation' => 
        array (
          'dev_requirement' => false,
          'provided' => 
          array (
            0 => '2.0|3.0',
          ),
        ),
        'symfony/finder' => 
        array (
          'pretty_version' => 'v8.1.1',
          'version' => '8.1.1.0',
          'reference' => 'e2989e762c70f9490fa3a00a0ac0fae5aa97a531',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/finder',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/http-foundation' => 
        array (
          'pretty_version' => 'v8.1.1',
          'version' => '8.1.1.0',
          'reference' => '6a168c8fcee806b57ac020244da14293d1f9a883',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/http-foundation',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/http-kernel' => 
        array (
          'pretty_version' => 'v8.1.1',
          'version' => '8.1.1.0',
          'reference' => '89d8d6e7fbab3d9eda89ccb5ecdf44a74c4ec9d2',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/http-kernel',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/mailer' => 
        array (
          'pretty_version' => 'v8.1.1',
          'version' => '8.1.1.0',
          'reference' => '4fa583a7377f28d54e4de442fba76375b2e20a12',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/mailer',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/mime' => 
        array (
          'pretty_version' => 'v8.1.0',
          'version' => '8.1.0.0',
          'reference' => 'b164ae7e3f7915aacfe9ee155f2f358502440664',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/mime',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/polyfill-ctype' => 
        array (
          'pretty_version' => 'v1.37.0',
          'version' => '1.37.0.0',
          'reference' => '141046a8f9477948ff284fa65be2095baafb94f2',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/polyfill-ctype',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/polyfill-intl-grapheme' => 
        array (
          'pretty_version' => 'v1.38.1',
          'version' => '1.38.1.0',
          'reference' => 'e9247d281d694a5120554d9afaf54e070e88a603',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/polyfill-intl-grapheme',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/polyfill-intl-idn' => 
        array (
          'pretty_version' => 'v1.38.1',
          'version' => '1.38.1.0',
          'reference' => 'dc21118016c039a66235cf93d96b435ffb282412',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/polyfill-intl-idn',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/polyfill-intl-normalizer' => 
        array (
          'pretty_version' => 'v1.38.0',
          'version' => '1.38.0.0',
          'reference' => '2d446c214bdbe5b71bde5011b060a05fece3ae6b',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/polyfill-intl-normalizer',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/polyfill-mbstring' => 
        array (
          'pretty_version' => 'v1.38.2',
          'version' => '1.38.2.0',
          'reference' => 'd3d318bad5e7a1bfbd026009c8bfb8d8f99ae6b6',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/polyfill-mbstring',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/polyfill-php80' => 
        array (
          'pretty_version' => 'v1.37.0',
          'version' => '1.37.0.0',
          'reference' => 'dfb55726c3a76ea3b6459fcfda1ec2d80a682411',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/polyfill-php80',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/polyfill-php83' => 
        array (
          'pretty_version' => 'v1.38.2',
          'version' => '1.38.2.0',
          'reference' => '796a26abb75ce49f3a84433cd81bf1009d73d5f8',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/polyfill-php83',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/polyfill-php84' => 
        array (
          'pretty_version' => 'v1.38.1',
          'version' => '1.38.1.0',
          'reference' => 'f4e1dfaee5b74aba5964fe1fd4dfc7ba5e3085fa',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/polyfill-php84',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/polyfill-php85' => 
        array (
          'pretty_version' => 'v1.38.1',
          'version' => '1.38.1.0',
          'reference' => 'ba2ba04f3352cfa2dcbbcb90aee13ed967f505b1',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/polyfill-php85',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/polyfill-php86' => 
        array (
          'pretty_version' => 'v1.38.0',
          'version' => '1.38.0.0',
          'reference' => 'fcec68d64f46dc84e1f6ffcf2c6dda40ff3143ad',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/polyfill-php86',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/polyfill-uuid' => 
        array (
          'pretty_version' => 'v1.37.0',
          'version' => '1.37.0.0',
          'reference' => '26dfec253c4cf3e51b541b52ddf7e42cb0908e94',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/polyfill-uuid',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/process' => 
        array (
          'pretty_version' => 'v8.1.0',
          'version' => '8.1.0.0',
          'reference' => 'c4a9e58f235a6bf7f97ffbfedae2687353ac79e5',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/process',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/routing' => 
        array (
          'pretty_version' => 'v8.1.0',
          'version' => '8.1.0.0',
          'reference' => 'fe0bfec72c8a806109fb9c3a5f2b898fe0c76eb3',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/routing',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/service-contracts' => 
        array (
          'pretty_version' => 'v3.7.1',
          'version' => '3.7.1.0',
          'reference' => 'c0a284bab1ed8aa0417e3d69250ab437739563a0',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/service-contracts',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/string' => 
        array (
          'pretty_version' => 'v8.1.0',
          'version' => '8.1.0.0',
          'reference' => 'afd5944f4005862d961efb85c8bbd5c523c4e3c9',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/string',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/translation' => 
        array (
          'pretty_version' => 'v8.1.1',
          'version' => '8.1.1.0',
          'reference' => '342b4218630dc2cf284cedcb2080c80b13404014',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/translation',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/translation-contracts' => 
        array (
          'pretty_version' => 'v3.7.1',
          'version' => '3.7.1.0',
          'reference' => 'ccb206b98faccc511ebae8e5fad50f2dc0b30621',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/translation-contracts',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/translation-implementation' => 
        array (
          'dev_requirement' => false,
          'provided' => 
          array (
            0 => '2.3|3.0',
          ),
        ),
        'symfony/uid' => 
        array (
          'pretty_version' => 'v8.1.0',
          'version' => '8.1.0.0',
          'reference' => '7393f157a55f7e70a4de0334435c55a5a8fe749a',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/uid',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'symfony/var-dumper' => 
        array (
          'pretty_version' => 'v8.1.1',
          'version' => '8.1.1.0',
          'reference' => '40096a2515a979f3125c5c928603995b8664c62a',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../symfony/var-dumper',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'ta-tikoma/phpunit-architecture-test' => 
        array (
          'pretty_version' => '0.8.7',
          'version' => '0.8.7.0',
          'reference' => '1248f3f506ca9641d4f68cebcd538fa489754db8',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../ta-tikoma/phpunit-architecture-test',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'thecodingmachine/safe' => 
        array (
          'pretty_version' => 'v3.4.0',
          'version' => '3.4.0.0',
          'reference' => '705683a25bacf0d4860c7dea4d7947bfd09eea19',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../thecodingmachine/safe',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'theseer/tokenizer' => 
        array (
          'pretty_version' => '2.0.1',
          'version' => '2.0.1.0',
          'reference' => '7989e43bf381af0eac72e4f0ca5bcbfa81658be4',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../theseer/tokenizer',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
        'tijsverkoyen/css-to-inline-styles' => 
        array (
          'pretty_version' => 'v2.4.0',
          'version' => '2.4.0.0',
          'reference' => 'f0292ccf0ec75843d65027214426b6b163b48b41',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../tijsverkoyen/css-to-inline-styles',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'vlucas/phpdotenv' => 
        array (
          'pretty_version' => 'v5.6.4',
          'version' => '5.6.4.0',
          'reference' => '416df702837983f8d5ff48c9c3fee4f5f57b980b',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../vlucas/phpdotenv',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'voku/portable-ascii' => 
        array (
          'pretty_version' => '2.1.1',
          'version' => '2.1.1.0',
          'reference' => '8e1051fe39379367aecf014f41744ce7539a856f',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../voku/portable-ascii',
          'aliases' => 
          array (
          ),
          'dev_requirement' => false,
        ),
        'webmozart/assert' => 
        array (
          'pretty_version' => '2.4.1',
          'version' => '2.4.1.0',
          'reference' => '2ccb7c2e821038c03a3e6e1700c570c158c55f70',
          'type' => 'library',
          'install_path' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../webmozart/assert',
          'aliases' => 
          array (
          ),
          'dev_requirement' => true,
        ),
      ),
    ),
  ),
  'executedFilesHashes' => 
  array (
    '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/larastan/larastan/bootstrap.php' => '5a3eacbf63b3e41659adfee92facededf8e020a932800f93c9a8b0e67f235805',
    'phar:///Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/phpstan/phpstan/phpstan.phar/stubs/runtime/Attribute85.php' => 'cb8b31e82c61ce197871c9e8a6f122256751f2ab606dd2be90846d4fa5f8933e',
    'phar:///Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/phpstan/phpstan/phpstan.phar/stubs/runtime/ReflectionAttribute.php' => 'c0068e383717870a304781d462f7e2afe1c6f24e9133851852a2aca96b4fa26f',
    'phar:///Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/phpstan/phpstan/phpstan.phar/stubs/runtime/ReflectionIntersectionType.php' => '65fe0a8bc6fe285d8ddc8798ab5b9299920af70db5ad74596bc08df823e7c5d9',
    'phar:///Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/phpstan/phpstan/phpstan.phar/stubs/runtime/ReflectionUnionType.php' => '1e2fe940e4ba4e00d9ee6adb2af3ee1bf333e6f8afe61c61deb038886d293427',
  ),
  'phpExtensions' => 
  array (
    0 => 'Core',
    1 => 'FFI',
    2 => 'PDO',
    3 => 'PDO_ODBC',
    4 => 'Phar',
    5 => 'Reflection',
    6 => 'SPL',
    7 => 'SimpleXML',
    8 => 'Zend OPcache',
    9 => 'bcmath',
    10 => 'bz2',
    11 => 'calendar',
    12 => 'ctype',
    13 => 'curl',
    14 => 'date',
    15 => 'dba',
    16 => 'dom',
    17 => 'exif',
    18 => 'fileinfo',
    19 => 'filter',
    20 => 'ftp',
    21 => 'gd',
    22 => 'gettext',
    23 => 'gmp',
    24 => 'hash',
    25 => 'iconv',
    26 => 'intl',
    27 => 'json',
    28 => 'ldap',
    29 => 'lexbor',
    30 => 'libxml',
    31 => 'mbstring',
    32 => 'mysqli',
    33 => 'mysqlnd',
    34 => 'odbc',
    35 => 'openssl',
    36 => 'pcntl',
    37 => 'pcre',
    38 => 'pdo_dblib',
    39 => 'pdo_mysql',
    40 => 'pdo_pgsql',
    41 => 'pdo_sqlite',
    42 => 'pgsql',
    43 => 'posix',
    44 => 'random',
    45 => 'readline',
    46 => 'session',
    47 => 'shmop',
    48 => 'snmp',
    49 => 'soap',
    50 => 'sockets',
    51 => 'sodium',
    52 => 'sqlite3',
    53 => 'standard',
    54 => 'sysvmsg',
    55 => 'sysvsem',
    56 => 'sysvshm',
    57 => 'tidy',
    58 => 'tokenizer',
    59 => 'uri',
    60 => 'xml',
    61 => 'xmlreader',
    62 => 'xmlwriter',
    63 => 'xsl',
    64 => 'zip',
    65 => 'zlib',
  ),
  'stubFiles' => 
  array (
  ),
  'level' => '6',
),
	'projectExtensionFiles' => array (
),
	'errorsCallback' => static function (): array { return array (
); },
	'locallyIgnoredErrorsCallback' => static function (): array { return array (
); },
	'linesToIgnore' => array (
),
	'unmatchedLineIgnores' => array (
),
	'collectedDataCallback' => static function (): array { return array (
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/CompleteInvoicePayment.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\ConstructorWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Actions\\Billing\\CompleteInvoicePayment',
        1 => 
        array (
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/StartCheckout.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\ConstructorWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Actions\\Billing\\StartCheckout',
        1 => 
        array (
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Customers/MergeCustomers.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Actions\\Customers\\MergeCustomers',
        1 => 'customerOwnedTables',
        2 => 'App\\Actions\\Customers\\MergeCustomers',
        3 => 
        array (
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/CreatePurchaseOrder.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\ConstructorWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Actions\\Inventory\\CreatePurchaseOrder',
        1 => 
        array (
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/ReceivePurchaseOrder.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\ConstructorWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Actions\\Inventory\\ReceivePurchaseOrder',
        1 => 
        array (
        ),
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Database\\Connection',
        1 => 'transaction',
        2 => 21,
      ),
    ),
    'PHPStan\\Rules\\Methods\\NamedArgumentParameterMethodCallsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Actions\\Inventory\\AdjustStock',
        1 => 'handle',
        2 => 'reference',
        3 => 42,
      ),
      1 => 
      array (
        0 => 'App\\Actions\\Inventory\\AdjustStock',
        1 => 'handle',
        2 => 'note',
        3 => 43,
      ),
      2 => 
      array (
        0 => 'App\\Actions\\Inventory\\AdjustStock',
        1 => 'handle',
        2 => 'userId',
        3 => 44,
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/TransferStock.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\ConstructorWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Actions\\Inventory\\TransferStock',
        1 => 
        array (
        ),
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Database\\Connection',
        1 => 'transaction',
        2 => 38,
      ),
    ),
    'PHPStan\\Rules\\Methods\\NamedArgumentParameterMethodCallsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Actions\\Inventory\\AdjustStock',
        1 => 'handle',
        2 => 'note',
        3 => 41,
      ),
      1 => 
      array (
        0 => 'App\\Actions\\Inventory\\AdjustStock',
        1 => 'handle',
        2 => 'userId',
        3 => 41,
      ),
      2 => 
      array (
        0 => 'App\\Actions\\Inventory\\AdjustStock',
        1 => 'handle',
        2 => 'note',
        3 => 46,
      ),
      3 => 
      array (
        0 => 'App\\Actions\\Inventory\\AdjustStock',
        1 => 'handle',
        2 => 'userId',
        3 => 46,
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/CreateOrder.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\ConstructorWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Actions\\Orders\\CreateOrder',
        1 => 
        array (
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/TransitionOrderStatus.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\ConstructorWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Actions\\Orders\\TransitionOrderStatus',
        1 => 
        array (
        ),
      ),
    ),
    'PHPStan\\Rules\\Methods\\NamedArgumentParameterMethodCallsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Actions\\Inventory\\AdjustStock',
        1 => 'handle',
        2 => 'reference',
        3 => 85,
      ),
      1 => 
      array (
        0 => 'App\\Actions\\Inventory\\AdjustStock',
        1 => 'handle',
        2 => 'note',
        3 => 86,
      ),
      2 => 
      array (
        0 => 'App\\Actions\\Inventory\\AdjustStock',
        1 => 'handle',
        2 => 'userId',
        3 => 87,
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Products/CreateProduct.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\ConstructorWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Actions\\Products\\CreateProduct',
        1 => 
        array (
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Products/UpdateProduct.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\ConstructorWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Actions\\Products\\UpdateProduct',
        1 => 
        array (
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/CreateTenant.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\ConstructorWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Actions\\Tenancy\\CreateTenant',
        1 => 
        array (
        ),
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Builder',
        1 => 'create',
        2 => 36,
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/InviteMember.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\ConstructorWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Actions\\Tenancy\\InviteMember',
        1 => 
        array (
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Enums/OrderStatus.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Enums\\OrderStatus',
        1 => 'allowedTransitions',
        2 => 'App\\Enums\\OrderStatus',
        3 => 
        array (
        ),
      ),
      1 => 
      array (
        0 => 'App\\Enums\\OrderStatus',
        1 => 'canTransitionTo',
        2 => 'App\\Enums\\OrderStatus',
        3 => 
        array (
          0 => 'm' . "\0" . 'app\\enums\\orderstatus' . "\0" . 'allowedtransitions',
        ),
      ),
      2 => 
      array (
        0 => 'App\\Enums\\OrderStatus',
        1 => 'stockIsCommitted',
        2 => 'App\\Enums\\OrderStatus',
        3 => 
        array (
        ),
      ),
      3 => 
      array (
        0 => 'App\\Enums\\OrderStatus',
        1 => 'isTerminal',
        2 => 'App\\Enums\\OrderStatus',
        3 => 
        array (
          0 => 'm' . "\0" . 'app\\enums\\orderstatus' . "\0" . 'allowedtransitions',
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Enums/TenantRole.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Enums\\TenantRole',
        1 => 'values',
        2 => 'App\\Enums\\TenantRole',
        3 => 
        array (
        ),
      ),
      1 => 
      array (
        0 => 'App\\Enums\\TenantRole',
        1 => 'invitable',
        2 => 'App\\Enums\\TenantRole',
        3 => 
        array (
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/AuthenticatedSessionController.php' => 
  array (
    'Larastan\\Larastan\\Collectors\\UsedViewFunctionCollector' => 
    array (
      0 => 'auth.login',
    ),
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Http\\Controllers\\Auth\\AuthenticatedSessionController',
        1 => 'create',
        2 => 'App\\Http\\Controllers\\Auth\\AuthenticatedSessionController',
        3 => 
        array (
          0 => 'f' . "\0" . 'view',
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/ConfirmablePasswordController.php' => 
  array (
    'Larastan\\Larastan\\Collectors\\UsedTranslationFunctionCollector' => 
    array (
      0 => 
      array (
        0 => 'auth.password',
        1 => 32,
      ),
    ),
    'Larastan\\Larastan\\Collectors\\UsedViewFunctionCollector' => 
    array (
      0 => 'auth.confirm-password',
    ),
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Http\\Controllers\\Auth\\ConfirmablePasswordController',
        1 => 'show',
        2 => 'App\\Http\\Controllers\\Auth\\ConfirmablePasswordController',
        3 => 
        array (
          0 => 'f' . "\0" . 'view',
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/NewPasswordController.php' => 
  array (
    'Larastan\\Larastan\\Collectors\\UsedViewFunctionCollector' => 
    array (
      0 => 'auth.reset-password',
    ),
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Http\\Controllers\\Auth\\NewPasswordController',
        1 => 'create',
        2 => 'App\\Http\\Controllers\\Auth\\NewPasswordController',
        3 => 
        array (
          0 => 'f' . "\0" . 'view',
        ),
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureFuncCallCollector' => 
    array (
      0 => 
      array (
        0 => 'event',
        1 => 51,
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/PasswordResetLinkController.php' => 
  array (
    'Larastan\\Larastan\\Collectors\\UsedViewFunctionCollector' => 
    array (
      0 => 'auth.forgot-password',
    ),
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Http\\Controllers\\Auth\\PasswordResetLinkController',
        1 => 'create',
        2 => 'App\\Http\\Controllers\\Auth\\PasswordResetLinkController',
        3 => 
        array (
          0 => 'f' . "\0" . 'view',
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/RegisteredUserController.php' => 
  array (
    'Larastan\\Larastan\\Collectors\\UsedViewFunctionCollector' => 
    array (
      0 => 'auth.register',
    ),
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Http\\Controllers\\Auth\\RegisteredUserController',
        1 => 'create',
        2 => 'App\\Http\\Controllers\\Auth\\RegisteredUserController',
        3 => 
        array (
          0 => 'f' . "\0" . 'view',
        ),
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureFuncCallCollector' => 
    array (
      0 => 
      array (
        0 => 'event',
        1 => 40,
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/BillingController.php' => 
  array (
    'Larastan\\Larastan\\Collectors\\UsedViewFunctionCollector' => 
    array (
      0 => 'billing.index',
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Gate',
        1 => 'authorize',
        2 => 21,
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/SslcommerzCallbackController.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\ConstructorWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Http\\Controllers\\Billing\\SslcommerzCallbackController',
        1 => 
        array (
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Customers/CustomerController.php' => 
  array (
    'Larastan\\Larastan\\Collectors\\UsedViewFunctionCollector' => 
    array (
      0 => 'customers.index',
      1 => 'customers.create',
      2 => 'customers.show',
      3 => 'customers.edit',
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Gate',
        1 => 'authorize',
        2 => 19,
      ),
      1 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Gate',
        1 => 'authorize',
        2 => 42,
      ),
      2 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Gate',
        1 => 'authorize',
        2 => 66,
      ),
      3 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Gate',
        1 => 'authorize',
        2 => 84,
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Customers/MergeCustomerController.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Gate',
        1 => 'authorize',
        2 => 17,
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/InventoryController.php' => 
  array (
    'Larastan\\Larastan\\Collectors\\UsedViewFunctionCollector' => 
    array (
      0 => 'inventory.index',
    ),
    'PHPStan\\Rules\\Methods\\NamedArgumentParameterMethodCallsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Actions\\Inventory\\AdjustStock',
        1 => 'handle',
        2 => 'note',
        3 => 53,
      ),
      1 => 
      array (
        0 => 'App\\Actions\\Inventory\\AdjustStock',
        1 => 'handle',
        2 => 'userId',
        3 => 54,
      ),
      2 => 
      array (
        0 => 'App\\Actions\\Inventory\\TransferStock',
        1 => 'handle',
        2 => 'note',
        3 => 67,
      ),
      3 => 
      array (
        0 => 'App\\Actions\\Inventory\\TransferStock',
        1 => 'handle',
        2 => 'userId',
        3 => 68,
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/PurchaseOrderController.php' => 
  array (
    'Larastan\\Larastan\\Collectors\\UsedViewFunctionCollector' => 
    array (
      0 => 'purchase-orders.index',
      1 => 'purchase-orders.create',
      2 => 'purchase-orders.show',
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Gate',
        1 => 'authorize',
        2 => 23,
      ),
      1 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Gate',
        1 => 'authorize',
        2 => 38,
      ),
      2 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Gate',
        1 => 'authorize',
        2 => 55,
      ),
      3 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Gate',
        1 => 'authorize',
        2 => 64,
      ),
      4 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Gate',
        1 => 'authorize',
        2 => 77,
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/WarehouseController.php' => 
  array (
    'Larastan\\Larastan\\Collectors\\UsedViewFunctionCollector' => 
    array (
      0 => 'warehouses.index',
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Gate',
        1 => 'authorize',
        2 => 16,
      ),
      1 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Builder',
        1 => 'create',
        2 => 25,
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Members/AcceptInvitationController.php' => 
  array (
    'Larastan\\Larastan\\Collectors\\UsedViewFunctionCollector' => 
    array (
      0 => 'auth.accept-invitation',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Members/InvitationController.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Gate',
        1 => 'authorize',
        2 => 27,
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Members/MemberController.php' => 
  array (
    'Larastan\\Larastan\\Collectors\\UsedViewFunctionCollector' => 
    array (
      0 => 'members.index',
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Gate',
        1 => 'authorize',
        2 => 16,
      ),
      1 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Gate',
        1 => 'authorize',
        2 => 29,
      ),
      2 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Gate',
        1 => 'authorize',
        2 => 38,
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Orders/OrderController.php' => 
  array (
    'Larastan\\Larastan\\Collectors\\UsedViewFunctionCollector' => 
    array (
      0 => 'orders.index',
      1 => 'orders.create',
      2 => 'orders.show',
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Gate',
        1 => 'authorize',
        2 => 26,
      ),
      1 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Gate',
        1 => 'authorize',
        2 => 59,
      ),
      2 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Gate',
        1 => 'authorize',
        2 => 95,
      ),
      3 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Gate',
        1 => 'authorize',
        2 => 125,
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Orders/OrderDocumentController.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Gate',
        1 => 'authorize',
        2 => 15,
      ),
      1 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Gate',
        1 => 'authorize',
        2 => 25,
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Products/CategoryController.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Gate',
        1 => 'authorize',
        2 => 17,
      ),
      1 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Builder',
        1 => 'create',
        2 => 26,
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Products/ProductController.php' => 
  array (
    'Larastan\\Larastan\\Collectors\\UsedViewFunctionCollector' => 
    array (
      0 => 'products.index',
      1 => 'products.create',
      2 => 'products.edit',
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Gate',
        1 => 'authorize',
        2 => 21,
      ),
      1 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Gate',
        1 => 'authorize',
        2 => 46,
      ),
      2 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Gate',
        1 => 'authorize',
        2 => 66,
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/ProfileController.php' => 
  array (
    'Larastan\\Larastan\\Collectors\\UsedViewFunctionCollector' => 
    array (
      0 => 'profile.edit',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Middleware/SetCurrentTenant.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\ConstructorWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Http\\Middleware\\SetCurrentTenant',
        1 => 
        array (
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Auth/LoginRequest.php' => 
  array (
    'Larastan\\Larastan\\Collectors\\UsedTranslationFunctionCollector' => 
    array (
      0 => 
      array (
        0 => 'auth.failed',
        1 => 49,
      ),
      1 => 
      array (
        0 => 'auth.throttle',
        1 => 72,
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Http\\Requests\\Auth\\LoginRequest',
        1 => 'authorize',
        2 => 'App\\Http\\Requests\\Auth\\LoginRequest',
        3 => 
        array (
        ),
      ),
      1 => 
      array (
        0 => 'App\\Http\\Requests\\Auth\\LoginRequest',
        1 => 'rules',
        2 => 'App\\Http\\Requests\\Auth\\LoginRequest',
        3 => 
        array (
        ),
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureFuncCallCollector' => 
    array (
      0 => 
      array (
        0 => 'event',
        1 => 67,
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\RateLimiter',
        1 => 'hit',
        2 => 46,
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Auth/RegisterRequest.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Http\\Requests\\Auth\\RegisterRequest',
        1 => 'authorize',
        2 => 'App\\Http\\Requests\\Auth\\RegisterRequest',
        3 => 
        array (
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Customers/StoreCustomerRequest.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Http\\Requests\\Customers\\StoreCustomerRequest',
        1 => 'rules',
        2 => 'App\\Http\\Requests\\Customers\\StoreCustomerRequest',
        3 => 
        array (
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Members/AcceptInvitationRequest.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Http\\Requests\\Members\\AcceptInvitationRequest',
        1 => 'authorize',
        2 => 'App\\Http\\Requests\\Members\\AcceptInvitationRequest',
        3 => 
        array (
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Members/StoreInvitationRequest.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Http\\Requests\\Members\\StoreInvitationRequest',
        1 => 'messages',
        2 => 'App\\Http\\Requests\\Members\\StoreInvitationRequest',
        3 => 
        array (
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Mail/TenantInvitationMail.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\ConstructorWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Mail\\TenantInvitationMail',
        1 => 
        array (
        ),
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Mail\\TenantInvitationMail',
        1 => 'envelope',
        2 => 'App\\Mail\\TenantInvitationMail',
        3 => 
        array (
          0 => 'm' . "\0" . 'illuminate\\mail\\mailables\\envelope' . "\0" . '__construct',
        ),
      ),
      1 => 
      array (
        0 => 'App\\Mail\\TenantInvitationMail',
        1 => 'content',
        2 => 'App\\Mail\\TenantInvitationMail',
        3 => 
        array (
          0 => 'm' . "\0" . 'illuminate\\mail\\mailables\\content' . "\0" . '__construct',
          1 => 'f' . "\0" . 'route',
        ),
      ),
    ),
    'PHPStan\\Rules\\Traits\\TraitUseCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Bus\\Queueable',
        1 => 'Illuminate\\Queue\\SerializesModels',
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Category.php' => 
  array (
    'PHPStan\\Rules\\Comparison\\ConstantConditionInTraitCollector' => 
    array (
      0 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::addGlobalScope(new \\App\\Models\\Scopes\\TenantScope()):15',
        3 => NULL,
      ),
      1 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::creating(function (\\Illuminate\\Database\\Eloquent\\Model $model): void {
    $context = app(\\App\\Support\\Tenancy\\TenantContext::class);
    if ($model->getAttribute(\'tenant_id\') === null && $context->check()) {
        $model->setAttribute(\'tenant_id\', $context->id());
    }
}):17',
        3 => NULL,
      ),
      2 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeFunctionCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'app(\\App\\Support\\Tenancy\\TenantContext::class):18',
        3 => NULL,
      ),
      3 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\IfConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      4 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\'):20',
        3 => NULL,
      ),
      5 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\StrictComparisonOfDifferentTypesRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      6 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      7 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      8 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      9 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      10 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->setAttribute(\'tenant_id\', $context->id()):21',
        3 => NULL,
      ),
      11 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->id():21',
        3 => NULL,
      ),
      12 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$this->belongsTo(\\App\\Models\\Tenant::class):31',
        3 => NULL,
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Model',
        1 => 'addGlobalScope',
        2 => 15,
      ),
    ),
    'PHPStan\\Rules\\Traits\\TraitUseCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
      ),
      1 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Concerns/BelongsToTenant.php' => 
  array (
    'PHPStan\\Rules\\Traits\\TraitDeclarationCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
        1 => 11,
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Customer.php' => 
  array (
    'PHPStan\\Rules\\Comparison\\ConstantConditionInTraitCollector' => 
    array (
      0 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::addGlobalScope(new \\App\\Models\\Scopes\\TenantScope()):15',
        3 => NULL,
      ),
      1 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::creating(function (\\Illuminate\\Database\\Eloquent\\Model $model): void {
    $context = app(\\App\\Support\\Tenancy\\TenantContext::class);
    if ($model->getAttribute(\'tenant_id\') === null && $context->check()) {
        $model->setAttribute(\'tenant_id\', $context->id());
    }
}):17',
        3 => NULL,
      ),
      2 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeFunctionCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'app(\\App\\Support\\Tenancy\\TenantContext::class):18',
        3 => NULL,
      ),
      3 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\IfConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      4 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\'):20',
        3 => NULL,
      ),
      5 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\StrictComparisonOfDifferentTypesRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      6 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      7 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      8 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      9 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      10 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->setAttribute(\'tenant_id\', $context->id()):21',
        3 => NULL,
      ),
      11 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->id():21',
        3 => NULL,
      ),
      12 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$this->belongsTo(\\App\\Models\\Tenant::class):31',
        3 => NULL,
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\Customer',
        1 => 'casts',
        2 => 'App\\Models\\Customer',
        3 => 
        array (
        ),
      ),
      1 => 
      array (
        0 => 'App\\Models\\Customer',
        1 => 'fullAddress',
        2 => 'App\\Models\\Customer',
        3 => 
        array (
          0 => 'f' . "\0" . 'array_filter',
        ),
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Model',
        1 => 'addGlobalScope',
        2 => 15,
      ),
    ),
    'PHPStan\\Rules\\Traits\\TraitUseCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
      ),
      1 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php' => 
  array (
    'PHPStan\\Rules\\Comparison\\ConstantConditionInTraitCollector' => 
    array (
      0 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::addGlobalScope(new \\App\\Models\\Scopes\\TenantScope()):15',
        3 => NULL,
      ),
      1 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::creating(function (\\Illuminate\\Database\\Eloquent\\Model $model): void {
    $context = app(\\App\\Support\\Tenancy\\TenantContext::class);
    if ($model->getAttribute(\'tenant_id\') === null && $context->check()) {
        $model->setAttribute(\'tenant_id\', $context->id());
    }
}):17',
        3 => NULL,
      ),
      2 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeFunctionCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'app(\\App\\Support\\Tenancy\\TenantContext::class):18',
        3 => NULL,
      ),
      3 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\IfConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      4 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\'):20',
        3 => NULL,
      ),
      5 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\StrictComparisonOfDifferentTypesRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      6 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      7 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      8 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      9 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      10 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->setAttribute(\'tenant_id\', $context->id()):21',
        3 => NULL,
      ),
      11 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->id():21',
        3 => NULL,
      ),
      12 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$this->belongsTo(\\App\\Models\\Tenant::class):31',
        3 => NULL,
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\Order',
        1 => 'casts',
        2 => 'App\\Models\\Order',
        3 => 
        array (
        ),
      ),
      1 => 
      array (
        0 => 'App\\Models\\Order',
        1 => 'shippingAddress',
        2 => 'App\\Models\\Order',
        3 => 
        array (
          0 => 'f' . "\0" . 'array_filter',
        ),
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Model',
        1 => 'addGlobalScope',
        2 => 15,
      ),
    ),
    'PHPStan\\Rules\\Traits\\TraitUseCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
      ),
      1 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
      2 => 
      array (
        0 => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/OrderItem.php' => 
  array (
    'PHPStan\\Rules\\Comparison\\ConstantConditionInTraitCollector' => 
    array (
      0 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::addGlobalScope(new \\App\\Models\\Scopes\\TenantScope()):15',
        3 => NULL,
      ),
      1 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::creating(function (\\Illuminate\\Database\\Eloquent\\Model $model): void {
    $context = app(\\App\\Support\\Tenancy\\TenantContext::class);
    if ($model->getAttribute(\'tenant_id\') === null && $context->check()) {
        $model->setAttribute(\'tenant_id\', $context->id());
    }
}):17',
        3 => NULL,
      ),
      2 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeFunctionCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'app(\\App\\Support\\Tenancy\\TenantContext::class):18',
        3 => NULL,
      ),
      3 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\IfConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      4 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\'):20',
        3 => NULL,
      ),
      5 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\StrictComparisonOfDifferentTypesRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      6 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      7 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      8 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      9 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      10 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->setAttribute(\'tenant_id\', $context->id()):21',
        3 => NULL,
      ),
      11 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->id():21',
        3 => NULL,
      ),
      12 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$this->belongsTo(\\App\\Models\\Tenant::class):31',
        3 => NULL,
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\OrderItem',
        1 => 'casts',
        2 => 'App\\Models\\OrderItem',
        3 => 
        array (
        ),
      ),
      1 => 
      array (
        0 => 'App\\Models\\OrderItem',
        1 => 'lineTotalPaisa',
        2 => 'App\\Models\\OrderItem',
        3 => 
        array (
        ),
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Model',
        1 => 'addGlobalScope',
        2 => 15,
      ),
    ),
    'PHPStan\\Rules\\Traits\\TraitUseCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
      ),
      1 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Payment.php' => 
  array (
    'PHPStan\\Rules\\Comparison\\ConstantConditionInTraitCollector' => 
    array (
      0 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::addGlobalScope(new \\App\\Models\\Scopes\\TenantScope()):15',
        3 => NULL,
      ),
      1 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::creating(function (\\Illuminate\\Database\\Eloquent\\Model $model): void {
    $context = app(\\App\\Support\\Tenancy\\TenantContext::class);
    if ($model->getAttribute(\'tenant_id\') === null && $context->check()) {
        $model->setAttribute(\'tenant_id\', $context->id());
    }
}):17',
        3 => NULL,
      ),
      2 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeFunctionCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'app(\\App\\Support\\Tenancy\\TenantContext::class):18',
        3 => NULL,
      ),
      3 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\IfConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      4 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\'):20',
        3 => NULL,
      ),
      5 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\StrictComparisonOfDifferentTypesRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      6 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      7 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      8 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      9 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      10 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->setAttribute(\'tenant_id\', $context->id()):21',
        3 => NULL,
      ),
      11 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->id():21',
        3 => NULL,
      ),
      12 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$this->belongsTo(\\App\\Models\\Tenant::class):31',
        3 => NULL,
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\Payment',
        1 => 'casts',
        2 => 'App\\Models\\Payment',
        3 => 
        array (
        ),
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Model',
        1 => 'addGlobalScope',
        2 => 15,
      ),
    ),
    'PHPStan\\Rules\\Traits\\TraitUseCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
      ),
      1 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Plan.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\Plan',
        1 => 'casts',
        2 => 'App\\Models\\Plan',
        3 => 
        array (
        ),
      ),
      1 => 
      array (
        0 => 'App\\Models\\Plan',
        1 => 'limitFor',
        2 => 'App\\Models\\Plan',
        3 => 
        array (
        ),
      ),
      2 => 
      array (
        0 => 'App\\Models\\Plan',
        1 => 'priceInBdt',
        2 => 'App\\Models\\Plan',
        3 => 
        array (
        ),
      ),
    ),
    'PHPStan\\Rules\\Traits\\TraitUseCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Product.php' => 
  array (
    'PHPStan\\Rules\\Comparison\\ConstantConditionInTraitCollector' => 
    array (
      0 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::addGlobalScope(new \\App\\Models\\Scopes\\TenantScope()):15',
        3 => NULL,
      ),
      1 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::creating(function (\\Illuminate\\Database\\Eloquent\\Model $model): void {
    $context = app(\\App\\Support\\Tenancy\\TenantContext::class);
    if ($model->getAttribute(\'tenant_id\') === null && $context->check()) {
        $model->setAttribute(\'tenant_id\', $context->id());
    }
}):17',
        3 => NULL,
      ),
      2 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeFunctionCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'app(\\App\\Support\\Tenancy\\TenantContext::class):18',
        3 => NULL,
      ),
      3 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\IfConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      4 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\'):20',
        3 => NULL,
      ),
      5 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\StrictComparisonOfDifferentTypesRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      6 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      7 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      8 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      9 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      10 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->setAttribute(\'tenant_id\', $context->id()):21',
        3 => NULL,
      ),
      11 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->id():21',
        3 => NULL,
      ),
      12 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$this->belongsTo(\\App\\Models\\Tenant::class):31',
        3 => NULL,
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\Product',
        1 => 'casts',
        2 => 'App\\Models\\Product',
        3 => 
        array (
        ),
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Model',
        1 => 'addGlobalScope',
        2 => 15,
      ),
    ),
    'PHPStan\\Rules\\Traits\\TraitUseCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
      ),
      1 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/ProductVariant.php' => 
  array (
    'PHPStan\\Rules\\Comparison\\ConstantConditionInTraitCollector' => 
    array (
      0 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::addGlobalScope(new \\App\\Models\\Scopes\\TenantScope()):15',
        3 => NULL,
      ),
      1 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::creating(function (\\Illuminate\\Database\\Eloquent\\Model $model): void {
    $context = app(\\App\\Support\\Tenancy\\TenantContext::class);
    if ($model->getAttribute(\'tenant_id\') === null && $context->check()) {
        $model->setAttribute(\'tenant_id\', $context->id());
    }
}):17',
        3 => NULL,
      ),
      2 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeFunctionCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'app(\\App\\Support\\Tenancy\\TenantContext::class):18',
        3 => NULL,
      ),
      3 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\IfConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      4 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\'):20',
        3 => NULL,
      ),
      5 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\StrictComparisonOfDifferentTypesRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      6 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      7 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      8 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      9 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      10 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->setAttribute(\'tenant_id\', $context->id()):21',
        3 => NULL,
      ),
      11 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->id():21',
        3 => NULL,
      ),
      12 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$this->belongsTo(\\App\\Models\\Tenant::class):31',
        3 => NULL,
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\ProductVariant',
        1 => 'casts',
        2 => 'App\\Models\\ProductVariant',
        3 => 
        array (
        ),
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Model',
        1 => 'addGlobalScope',
        2 => 15,
      ),
    ),
    'PHPStan\\Rules\\Traits\\TraitUseCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
      ),
      1 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/PurchaseOrder.php' => 
  array (
    'PHPStan\\Rules\\Comparison\\ConstantConditionInTraitCollector' => 
    array (
      0 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::addGlobalScope(new \\App\\Models\\Scopes\\TenantScope()):15',
        3 => NULL,
      ),
      1 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::creating(function (\\Illuminate\\Database\\Eloquent\\Model $model): void {
    $context = app(\\App\\Support\\Tenancy\\TenantContext::class);
    if ($model->getAttribute(\'tenant_id\') === null && $context->check()) {
        $model->setAttribute(\'tenant_id\', $context->id());
    }
}):17',
        3 => NULL,
      ),
      2 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeFunctionCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'app(\\App\\Support\\Tenancy\\TenantContext::class):18',
        3 => NULL,
      ),
      3 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\IfConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      4 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\'):20',
        3 => NULL,
      ),
      5 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\StrictComparisonOfDifferentTypesRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      6 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      7 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      8 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      9 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      10 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->setAttribute(\'tenant_id\', $context->id()):21',
        3 => NULL,
      ),
      11 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->id():21',
        3 => NULL,
      ),
      12 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$this->belongsTo(\\App\\Models\\Tenant::class):31',
        3 => NULL,
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\PurchaseOrder',
        1 => 'casts',
        2 => 'App\\Models\\PurchaseOrder',
        3 => 
        array (
        ),
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Model',
        1 => 'addGlobalScope',
        2 => 15,
      ),
    ),
    'PHPStan\\Rules\\Traits\\TraitUseCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
      ),
      1 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/PurchaseOrderItem.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\PurchaseOrderItem',
        1 => 'casts',
        2 => 'App\\Models\\PurchaseOrderItem',
        3 => 
        array (
        ),
      ),
    ),
    'PHPStan\\Rules\\Traits\\TraitUseCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/StockLevel.php' => 
  array (
    'PHPStan\\Rules\\Comparison\\ConstantConditionInTraitCollector' => 
    array (
      0 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::addGlobalScope(new \\App\\Models\\Scopes\\TenantScope()):15',
        3 => NULL,
      ),
      1 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::creating(function (\\Illuminate\\Database\\Eloquent\\Model $model): void {
    $context = app(\\App\\Support\\Tenancy\\TenantContext::class);
    if ($model->getAttribute(\'tenant_id\') === null && $context->check()) {
        $model->setAttribute(\'tenant_id\', $context->id());
    }
}):17',
        3 => NULL,
      ),
      2 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeFunctionCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'app(\\App\\Support\\Tenancy\\TenantContext::class):18',
        3 => NULL,
      ),
      3 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\IfConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      4 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\'):20',
        3 => NULL,
      ),
      5 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\StrictComparisonOfDifferentTypesRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      6 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      7 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      8 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      9 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      10 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->setAttribute(\'tenant_id\', $context->id()):21',
        3 => NULL,
      ),
      11 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->id():21',
        3 => NULL,
      ),
      12 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$this->belongsTo(\\App\\Models\\Tenant::class):31',
        3 => NULL,
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\StockLevel',
        1 => 'casts',
        2 => 'App\\Models\\StockLevel',
        3 => 
        array (
        ),
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Model',
        1 => 'addGlobalScope',
        2 => 15,
      ),
    ),
    'PHPStan\\Rules\\Traits\\TraitUseCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
      ),
      1 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/StockMovement.php' => 
  array (
    'PHPStan\\Rules\\Comparison\\ConstantConditionInTraitCollector' => 
    array (
      0 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::addGlobalScope(new \\App\\Models\\Scopes\\TenantScope()):15',
        3 => NULL,
      ),
      1 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::creating(function (\\Illuminate\\Database\\Eloquent\\Model $model): void {
    $context = app(\\App\\Support\\Tenancy\\TenantContext::class);
    if ($model->getAttribute(\'tenant_id\') === null && $context->check()) {
        $model->setAttribute(\'tenant_id\', $context->id());
    }
}):17',
        3 => NULL,
      ),
      2 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeFunctionCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'app(\\App\\Support\\Tenancy\\TenantContext::class):18',
        3 => NULL,
      ),
      3 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\IfConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      4 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\'):20',
        3 => NULL,
      ),
      5 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\StrictComparisonOfDifferentTypesRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      6 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      7 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      8 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      9 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      10 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->setAttribute(\'tenant_id\', $context->id()):21',
        3 => NULL,
      ),
      11 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->id():21',
        3 => NULL,
      ),
      12 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$this->belongsTo(\\App\\Models\\Tenant::class):31',
        3 => NULL,
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\StockMovement',
        1 => 'casts',
        2 => 'App\\Models\\StockMovement',
        3 => 
        array (
        ),
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Model',
        1 => 'addGlobalScope',
        2 => 15,
      ),
    ),
    'PHPStan\\Rules\\Traits\\TraitUseCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
      ),
      1 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Subscription.php' => 
  array (
    'PHPStan\\Rules\\Comparison\\ConstantConditionInTraitCollector' => 
    array (
      0 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::addGlobalScope(new \\App\\Models\\Scopes\\TenantScope()):15',
        3 => NULL,
      ),
      1 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::creating(function (\\Illuminate\\Database\\Eloquent\\Model $model): void {
    $context = app(\\App\\Support\\Tenancy\\TenantContext::class);
    if ($model->getAttribute(\'tenant_id\') === null && $context->check()) {
        $model->setAttribute(\'tenant_id\', $context->id());
    }
}):17',
        3 => NULL,
      ),
      2 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeFunctionCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'app(\\App\\Support\\Tenancy\\TenantContext::class):18',
        3 => NULL,
      ),
      3 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\IfConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      4 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\'):20',
        3 => NULL,
      ),
      5 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\StrictComparisonOfDifferentTypesRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      6 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      7 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      8 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      9 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      10 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->setAttribute(\'tenant_id\', $context->id()):21',
        3 => NULL,
      ),
      11 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->id():21',
        3 => NULL,
      ),
      12 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$this->belongsTo(\\App\\Models\\Tenant::class):31',
        3 => NULL,
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\Subscription',
        1 => 'casts',
        2 => 'App\\Models\\Subscription',
        3 => 
        array (
        ),
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Model',
        1 => 'addGlobalScope',
        2 => 15,
      ),
    ),
    'PHPStan\\Rules\\Traits\\TraitUseCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
      ),
      1 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/SubscriptionInvoice.php' => 
  array (
    'PHPStan\\Rules\\Comparison\\ConstantConditionInTraitCollector' => 
    array (
      0 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::addGlobalScope(new \\App\\Models\\Scopes\\TenantScope()):15',
        3 => NULL,
      ),
      1 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::creating(function (\\Illuminate\\Database\\Eloquent\\Model $model): void {
    $context = app(\\App\\Support\\Tenancy\\TenantContext::class);
    if ($model->getAttribute(\'tenant_id\') === null && $context->check()) {
        $model->setAttribute(\'tenant_id\', $context->id());
    }
}):17',
        3 => NULL,
      ),
      2 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeFunctionCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'app(\\App\\Support\\Tenancy\\TenantContext::class):18',
        3 => NULL,
      ),
      3 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\IfConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      4 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\'):20',
        3 => NULL,
      ),
      5 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\StrictComparisonOfDifferentTypesRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      6 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      7 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      8 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      9 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      10 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->setAttribute(\'tenant_id\', $context->id()):21',
        3 => NULL,
      ),
      11 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->id():21',
        3 => NULL,
      ),
      12 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$this->belongsTo(\\App\\Models\\Tenant::class):31',
        3 => NULL,
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\SubscriptionInvoice',
        1 => 'casts',
        2 => 'App\\Models\\SubscriptionInvoice',
        3 => 
        array (
        ),
      ),
      1 => 
      array (
        0 => 'App\\Models\\SubscriptionInvoice',
        1 => 'isPaid',
        2 => 'App\\Models\\SubscriptionInvoice',
        3 => 
        array (
        ),
      ),
      2 => 
      array (
        0 => 'App\\Models\\SubscriptionInvoice',
        1 => 'amountInBdt',
        2 => 'App\\Models\\SubscriptionInvoice',
        3 => 
        array (
        ),
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Model',
        1 => 'addGlobalScope',
        2 => 15,
      ),
    ),
    'PHPStan\\Rules\\Traits\\TraitUseCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
      ),
      1 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Tenant.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\Tenant',
        1 => 'casts',
        2 => 'App\\Models\\Tenant',
        3 => 
        array (
        ),
      ),
      1 => 
      array (
        0 => 'App\\Models\\Tenant',
        1 => 'isActive',
        2 => 'App\\Models\\Tenant',
        3 => 
        array (
        ),
      ),
    ),
    'PHPStan\\Rules\\Traits\\TraitUseCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/TenantInvitation.php' => 
  array (
    'PHPStan\\Rules\\Comparison\\ConstantConditionInTraitCollector' => 
    array (
      0 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::addGlobalScope(new \\App\\Models\\Scopes\\TenantScope()):15',
        3 => NULL,
      ),
      1 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::creating(function (\\Illuminate\\Database\\Eloquent\\Model $model): void {
    $context = app(\\App\\Support\\Tenancy\\TenantContext::class);
    if ($model->getAttribute(\'tenant_id\') === null && $context->check()) {
        $model->setAttribute(\'tenant_id\', $context->id());
    }
}):17',
        3 => NULL,
      ),
      2 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeFunctionCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'app(\\App\\Support\\Tenancy\\TenantContext::class):18',
        3 => NULL,
      ),
      3 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\IfConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      4 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\'):20',
        3 => NULL,
      ),
      5 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\StrictComparisonOfDifferentTypesRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      6 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      7 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      8 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      9 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      10 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->setAttribute(\'tenant_id\', $context->id()):21',
        3 => NULL,
      ),
      11 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->id():21',
        3 => NULL,
      ),
      12 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$this->belongsTo(\\App\\Models\\Tenant::class):31',
        3 => NULL,
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\TenantInvitation',
        1 => 'casts',
        2 => 'App\\Models\\TenantInvitation',
        3 => 
        array (
        ),
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Model',
        1 => 'addGlobalScope',
        2 => 15,
      ),
    ),
    'PHPStan\\Rules\\Traits\\TraitUseCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
      ),
      1 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/User.php' => 
  array (
    'PHPStan\\Rules\\Comparison\\ConstantConditionInTraitCollector' => 
    array (
      0 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::addGlobalScope(new \\App\\Models\\Scopes\\TenantScope()):15',
        3 => NULL,
      ),
      1 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::creating(function (\\Illuminate\\Database\\Eloquent\\Model $model): void {
    $context = app(\\App\\Support\\Tenancy\\TenantContext::class);
    if ($model->getAttribute(\'tenant_id\') === null && $context->check()) {
        $model->setAttribute(\'tenant_id\', $context->id());
    }
}):17',
        3 => NULL,
      ),
      2 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeFunctionCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'app(\\App\\Support\\Tenancy\\TenantContext::class):18',
        3 => NULL,
      ),
      3 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\IfConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      4 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\'):20',
        3 => NULL,
      ),
      5 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\StrictComparisonOfDifferentTypesRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      6 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      7 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      8 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      9 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      10 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->setAttribute(\'tenant_id\', $context->id()):21',
        3 => NULL,
      ),
      11 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->id():21',
        3 => NULL,
      ),
      12 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$this->belongsTo(\\App\\Models\\Tenant::class):31',
        3 => NULL,
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\User',
        1 => 'casts',
        2 => 'App\\Models\\User',
        3 => 
        array (
        ),
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Model',
        1 => 'addGlobalScope',
        2 => 15,
      ),
    ),
    'PHPStan\\Rules\\Traits\\TraitUseCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
      ),
      1 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
        1 => 'Illuminate\\Notifications\\Notifiable',
      ),
      2 => 
      array (
        0 => 'Spatie\\Permission\\Traits\\HasRoles',
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Warehouse.php' => 
  array (
    'PHPStan\\Rules\\Comparison\\ConstantConditionInTraitCollector' => 
    array (
      0 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::addGlobalScope(new \\App\\Models\\Scopes\\TenantScope()):15',
        3 => NULL,
      ),
      1 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeStaticMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'static::creating(function (\\Illuminate\\Database\\Eloquent\\Model $model): void {
    $context = app(\\App\\Support\\Tenancy\\TenantContext::class);
    if ($model->getAttribute(\'tenant_id\') === null && $context->check()) {
        $model->setAttribute(\'tenant_id\', $context->id());
    }
}):17',
        3 => NULL,
      ),
      2 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeFunctionCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => 'app(\\App\\Support\\Tenancy\\TenantContext::class):18',
        3 => NULL,
      ),
      3 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\IfConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      4 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\'):20',
        3 => NULL,
      ),
      5 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\StrictComparisonOfDifferentTypesRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      6 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      7 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null:20',
        3 => NULL,
      ),
      8 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->check():20',
        3 => NULL,
      ),
      9 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\BooleanAndConstantConditionRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->getAttribute(\'tenant_id\') === null && $context->check():20',
        3 => NULL,
      ),
      10 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$model->setAttribute(\'tenant_id\', $context->id()):21',
        3 => NULL,
      ),
      11 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$context->id():21',
        3 => NULL,
      ),
      12 => 
      array (
        0 => 'PHPStan\\Rules\\Comparison\\ImpossibleCheckTypeMethodCallRule',
        1 => 'App\\Models\\Concerns\\BelongsToTenant',
        2 => '$this->belongsTo(\\App\\Models\\Tenant::class):31',
        3 => NULL,
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\Warehouse',
        1 => 'casts',
        2 => 'App\\Models\\Warehouse',
        3 => 
        array (
        ),
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Model',
        1 => 'addGlobalScope',
        2 => 15,
      ),
    ),
    'PHPStan\\Rules\\Traits\\TraitUseCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
      ),
      1 => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/CustomerPolicy.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Policies\\CustomerPolicy',
        1 => 'viewAny',
        2 => 'App\\Policies\\CustomerPolicy',
        3 => 
        array (
        ),
      ),
      1 => 
      array (
        0 => 'App\\Policies\\CustomerPolicy',
        1 => 'view',
        2 => 'App\\Policies\\CustomerPolicy',
        3 => 
        array (
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/OrderPolicy.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Policies\\OrderPolicy',
        1 => 'viewAny',
        2 => 'App\\Policies\\OrderPolicy',
        3 => 
        array (
        ),
      ),
      1 => 
      array (
        0 => 'App\\Policies\\OrderPolicy',
        1 => 'view',
        2 => 'App\\Policies\\OrderPolicy',
        3 => 
        array (
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/ProductPolicy.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Policies\\ProductPolicy',
        1 => 'viewAny',
        2 => 'App\\Policies\\ProductPolicy',
        3 => 
        array (
        ),
      ),
      1 => 
      array (
        0 => 'App\\Policies\\ProductPolicy',
        1 => 'view',
        2 => 'App\\Policies\\ProductPolicy',
        3 => 
        array (
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/PurchaseOrderPolicy.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Policies\\PurchaseOrderPolicy',
        1 => 'viewAny',
        2 => 'App\\Policies\\PurchaseOrderPolicy',
        3 => 
        array (
        ),
      ),
      1 => 
      array (
        0 => 'App\\Policies\\PurchaseOrderPolicy',
        1 => 'view',
        2 => 'App\\Policies\\PurchaseOrderPolicy',
        3 => 
        array (
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/WarehousePolicy.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Policies\\WarehousePolicy',
        1 => 'viewAny',
        2 => 'App\\Policies\\WarehousePolicy',
        3 => 
        array (
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Providers/HorizonServiceProvider.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\PossiblyPureStaticCallCollector' => 
    array (
      0 => 
      array (
        0 => 'Illuminate\\Support\\Facades\\Gate',
        1 => 'define',
        2 => 30,
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Rules/BangladeshiPhone.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Rules\\BangladeshiPhone',
        1 => 'normalize',
        2 => 'App\\Rules\\BangladeshiPhone',
        3 => 
        array (
          0 => 'f' . "\0" . 'preg_replace',
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Billing/PlanLimitExceededException.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\ConstructorWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Services\\Billing\\PlanLimitExceededException',
        1 => 
        array (
          0 => 'f' . "\0" . 'str_replace',
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Billing/UsageMeterService.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Services\\Billing\\UsageMeterService',
        1 => 'has',
        2 => 'App\\Services\\Billing\\UsageMeterService',
        3 => 
        array (
        ),
      ),
      1 => 
      array (
        0 => 'App\\Services\\Billing\\UsageMeterService',
        1 => 'metrics',
        2 => 'App\\Services\\Billing\\UsageMeterService',
        3 => 
        array (
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Inventory/InsufficientStockException.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\ConstructorWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Services\\Inventory\\InsufficientStockException',
        1 => 
        array (
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Orders/InvalidOrderTransitionException.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\ConstructorWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Services\\Orders\\InvalidOrderTransitionException',
        1 => 
        array (
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/BkashGateway.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\ConstructorWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Services\\Payments\\BkashGateway',
        1 => 
        array (
        ),
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Services\\Payments\\BkashGateway',
        1 => 'name',
        2 => 'App\\Services\\Payments\\BkashGateway',
        3 => 
        array (
        ),
      ),
      1 => 
      array (
        0 => 'App\\Services\\Payments\\BkashGateway',
        1 => 'baseUrl',
        2 => 'App\\Services\\Payments\\BkashGateway',
        3 => 
        array (
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/PaymentManager.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Services\\Payments\\PaymentManager',
        1 => 'available',
        2 => 'App\\Services\\Payments\\PaymentManager',
        3 => 
        array (
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/PaymentResult.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\ConstructorWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Services\\Payments\\PaymentResult',
        1 => 
        array (
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/RefundResult.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\ConstructorWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Services\\Payments\\RefundResult',
        1 => 
        array (
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/SslcommerzGateway.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\ConstructorWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Services\\Payments\\SslcommerzGateway',
        1 => 
        array (
        ),
      ),
    ),
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Services\\Payments\\SslcommerzGateway',
        1 => 'name',
        2 => 'App\\Services\\Payments\\SslcommerzGateway',
        3 => 
        array (
        ),
      ),
      1 => 
      array (
        0 => 'App\\Services\\Payments\\SslcommerzGateway',
        1 => 'baseUrl',
        2 => 'App\\Services\\Payments\\SslcommerzGateway',
        3 => 
        array (
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Support/Tenancy/TenantContext.php' => 
  array (
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\Support\\Tenancy\\TenantContext',
        1 => 'get',
        2 => 'App\\Support\\Tenancy\\TenantContext',
        3 => 
        array (
        ),
      ),
      1 => 
      array (
        0 => 'App\\Support\\Tenancy\\TenantContext',
        1 => 'id',
        2 => 'App\\Support\\Tenancy\\TenantContext',
        3 => 
        array (
        ),
      ),
      2 => 
      array (
        0 => 'App\\Support\\Tenancy\\TenantContext',
        1 => 'check',
        2 => 'App\\Support\\Tenancy\\TenantContext',
        3 => 
        array (
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/View/Components/AppLayout.php' => 
  array (
    'Larastan\\Larastan\\Collectors\\UsedViewFunctionCollector' => 
    array (
      0 => 'layouts.app',
    ),
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\View\\Components\\AppLayout',
        1 => 'render',
        2 => 'App\\View\\Components\\AppLayout',
        3 => 
        array (
          0 => 'f' . "\0" . 'view',
        ),
      ),
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/View/Components/GuestLayout.php' => 
  array (
    'Larastan\\Larastan\\Collectors\\UsedViewFunctionCollector' => 
    array (
      0 => 'layouts.guest',
    ),
    'PHPStan\\Rules\\DeadCode\\MethodWithoutImpurePointsCollector' => 
    array (
      0 => 
      array (
        0 => 'App\\View\\Components\\GuestLayout',
        1 => 'render',
        2 => 'App\\View\\Components\\GuestLayout',
        3 => 
        array (
          0 => 'f' . "\0" . 'view',
        ),
      ),
    ),
  ),
); },
	'dependencies' => array (
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/ActivateSubscription.php' => 
  array (
    'fileHash' => '4569cfbfb7e125db729d0171af921eea7226e7adc0f766a6d6ae12ef23236f60',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/CompleteInvoicePayment.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/CompleteInvoicePayment.php' => 
  array (
    'fileHash' => 'f5d67bcace49c2e3172a1f2182b43cc6c3b4db9be9029309f382b1a5ec7938de',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/BkashCallbackController.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/SslcommerzCallbackController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/StartCheckout.php' => 
  array (
    'fileHash' => '3c4d9178c30e8efcd96f0478eef8e696ccce271a9ad4441b8a1c87c19cfebbcd',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/CheckoutController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/StartTrial.php' => 
  array (
    'fileHash' => 'c09aa9622a9aee2cd30541f37a5e02f00b75aa7182a355d9d093ba9d37cdb85b',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/RegisteredUserController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Customers/FindOrCreateCustomer.php' => 
  array (
    'fileHash' => '34d01267fb5b9d0c2e1205d7474545970130f874f8932f3259290513caf44687',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/CreateOrder.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Customers/CustomerController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Customers/MergeCustomers.php' => 
  array (
    'fileHash' => '7e2b0299b79897d8c1121a19d5fc50a39fd9141daa94609dd5e6e7a6ede95789',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Customers/MergeCustomerController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/AdjustStock.php' => 
  array (
    'fileHash' => '5f3d360fc40c8cd9f0253fe26a3ca35e3a77cc2725eea5b06d0bdd4fd9f9adbb',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/ReceivePurchaseOrder.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/TransferStock.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/TransitionOrderStatus.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/InventoryController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/CreatePurchaseOrder.php' => 
  array (
    'fileHash' => 'f5bb1980af1814a62784ea2260afc8380743bde48b27d9b733b65b451550b3e3',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/PurchaseOrderController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/RecalculateStock.php' => 
  array (
    'fileHash' => '341f797f835e33e66a17c5aaf21759afc39437cc16aa4c6603030c29eb04f127',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/ReceivePurchaseOrder.php' => 
  array (
    'fileHash' => '5867c74961c393bb134cce729529703efd8a8acfba38ce8fcf4af8ad5834b8a0',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/PurchaseOrderController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/TransferStock.php' => 
  array (
    'fileHash' => '409e211d13cb6baca243f7ff1f6138f51bc9c4878c629d32a7cad30423574510',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/InventoryController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/CreateOrder.php' => 
  array (
    'fileHash' => 'a02cf862321e12d7e502a439109dd60b7426239b2ebf33b27481c38c7b24dd11',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Orders/OrderController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/TransitionOrderStatus.php' => 
  array (
    'fileHash' => '78aed51e41d9f43435266ab8438433112929f821126a04cfe52afbbda64ee471',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Orders/OrderController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Products/CreateProduct.php' => 
  array (
    'fileHash' => '7166e576d493ff82b36173e3c54c3d884c4d4122963595ee60df1c0021f94ccb',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Products/ProductController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Products/UpdateProduct.php' => 
  array (
    'fileHash' => 'a97222e64c636a4587667afa8bfac47953f27fcf1601d279c6c425dd9d9354a4',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Products/ProductController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/AcceptInvitation.php' => 
  array (
    'fileHash' => '80294c292f9770492bf27caa7737a1648b79776e0d415b746471ecbde6a4ced8',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Members/AcceptInvitationController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/CreateTenant.php' => 
  array (
    'fileHash' => '73969dd26a62f1652b7106625d7a068128b8b067f20f0148ef0277376c2dc4e4',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/RegisteredUserController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/InviteMember.php' => 
  array (
    'fileHash' => '14a53844fd52b8d19dd0722bce2a650279c25ba49663295b45c3849089b73524',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Members/InvitationController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/SetupTenantRoles.php' => 
  array (
    'fileHash' => '73ae95bfde783a8e701d313393e556b5a64d5d14d5885922fcfd7da26a523e20',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/CreateTenant.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Enums/InvoiceStatus.php' => 
  array (
    'fileHash' => 'd7fea74484b5536d7bc0b6ab885bcf5915221bb4414895c965bcfc86cdd55796',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/ActivateSubscription.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/CompleteInvoicePayment.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/StartCheckout.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/BillingController.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/SslcommerzCallbackController.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Payment.php',
      6 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/SubscriptionInvoice.php',
      7 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/BkashGateway.php',
      8 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/Contracts/PaymentGateway.php',
      9 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/SslcommerzGateway.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Enums/OrderChannel.php' => 
  array (
    'fileHash' => '787c7f57304ebdb79f2937b2cfb934e31b5346350a43462ba3543d46c1b0e4b3',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/CreateOrder.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/TransitionOrderStatus.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Customers/CustomerController.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Orders/OrderController.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Orders/OrderDocumentController.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Orders/StoreOrderRequest.php',
      6 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Orders/TransitionOrderRequest.php',
      7 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Customer.php',
      8 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
      9 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/OrderItem.php',
      10 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/OrderPolicy.php',
      11 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Providers/BillingServiceProvider.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Enums/OrderStatus.php' => 
  array (
    'fileHash' => '5012fb9ec6528c75bce73e1d459d841f75deede5599bd3edd7ac32b2b19fd56b',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/CreateOrder.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/TransitionOrderStatus.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Customers/CustomerController.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Orders/OrderController.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Orders/OrderDocumentController.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Orders/StoreOrderRequest.php',
      6 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Orders/TransitionOrderRequest.php',
      7 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Customer.php',
      8 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
      9 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/OrderItem.php',
      10 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/OrderPolicy.php',
      11 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Providers/BillingServiceProvider.php',
      12 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Orders/InvalidOrderTransitionException.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Enums/PaymentMethod.php' => 
  array (
    'fileHash' => '7fa0308aab9e203c2c45904d30e8da82a6133fddf99f403ed135df12c5498d3c',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/CreateOrder.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/TransitionOrderStatus.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Customers/CustomerController.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Orders/OrderController.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Orders/OrderDocumentController.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Orders/StoreOrderRequest.php',
      6 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Orders/TransitionOrderRequest.php',
      7 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Customer.php',
      8 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
      9 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/OrderItem.php',
      10 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/OrderPolicy.php',
      11 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Providers/BillingServiceProvider.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Enums/PaymentStatus.php' => 
  array (
    'fileHash' => '8f069224b5305669fbb87eebb893be0a542432fd94c27c760c7f247020afa530',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/CompleteInvoicePayment.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/StartCheckout.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/SslcommerzCallbackController.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Payment.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/SubscriptionInvoice.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/BkashGateway.php',
      6 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/Contracts/PaymentGateway.php',
      7 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/SslcommerzGateway.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Enums/PurchaseOrderStatus.php' => 
  array (
    'fileHash' => '3d4d99bccb518bffee0d939c9fb8bece3da0f0d6217d2ddebb3ea62bb2f1f5f4',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/CreatePurchaseOrder.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/ReceivePurchaseOrder.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/PurchaseOrderController.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Inventory/StorePurchaseOrderRequest.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/PurchaseOrder.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/PurchaseOrderItem.php',
      6 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/PurchaseOrderPolicy.php',
      7 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Providers/BillingServiceProvider.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Enums/StockMovementType.php' => 
  array (
    'fileHash' => '8713c1264cffc386a11ee6583e62a60e1d919b83081fd87ac14efb7214856994',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/AdjustStock.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/RecalculateStock.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/ReceivePurchaseOrder.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/TransferStock.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/TransitionOrderStatus.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/InventoryController.php',
      6 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/ProductVariant.php',
      7 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/StockMovement.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Enums/SubscriptionStatus.php' => 
  array (
    'fileHash' => '364924d4cca07c9446f3611d793e31003704c4b697107ebc1bd2561c3364770a',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/ActivateSubscription.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/CompleteInvoicePayment.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/StartTrial.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/RegisteredUserController.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/BillingController.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Plan.php',
      6 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Subscription.php',
      7 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Tenant.php',
      8 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Billing/UsageMeterService.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Enums/TenantRole.php' => 
  array (
    'fileHash' => '9bdc2ffbfe556fe634367d18316715311b67377c8bd9cdd7745c75cce5405af9',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/CreateTenant.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/SetupTenantRoles.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Members/StoreInvitationRequest.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/UserPolicy.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/AuthenticatedSessionController.php' => 
  array (
    'fileHash' => 'aaea7217b1eeeaa061b07c4e820d995fe180e6816e5866a62295c2f6f0c12f4b',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/ConfirmablePasswordController.php' => 
  array (
    'fileHash' => '7322ce4e2ccdf76d1583cd84d27f5708436ffc91d7d00ee7abbde40f3e403ba7',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/NewPasswordController.php' => 
  array (
    'fileHash' => '64300ff2989baeb1924c6b0d698cdcd189796ed45d5b14135a03c4607e4007af',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/PasswordController.php' => 
  array (
    'fileHash' => '81f68e0aa74f66038082364499dde9a1b1d93ca961448bd8b46bc77aa17117fd',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/PasswordResetLinkController.php' => 
  array (
    'fileHash' => '82a07fee8b04223bf3587e5d3458de77275335104efa304aaf9e4a2dad1dea8c',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/RegisteredUserController.php' => 
  array (
    'fileHash' => 'a810525b412149ae1b6993233a644cea53778c36bb0eeb8fc4c70d0597d15d1c',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/BillingController.php' => 
  array (
    'fileHash' => '6bfe203158228e9c024d529ac0e27357a27b5dbbb1e91d753effa3e2d386ad36',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/BkashCallbackController.php' => 
  array (
    'fileHash' => '8f1a69a1fce636bd9c6d6b5eeda03f62f9be9ecaa918d6f074173d2ac2ef2128',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/CheckoutController.php' => 
  array (
    'fileHash' => '0ab15d4e89b42233baec97857afa021dcba878d347a6f824f996000ceb43bdc0',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/SslcommerzCallbackController.php' => 
  array (
    'fileHash' => 'dfa46076d7a3e51a8166fff62579ce3d048ca9cafb6b05d4d166aa8448a53555',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Controller.php' => 
  array (
    'fileHash' => '25d1c1ef8e6cc8a376553faacfba2b07d9dfaee9bdbb84f14f77517580e9deb1',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/AuthenticatedSessionController.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/ConfirmablePasswordController.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/EmailVerificationNotificationController.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/EmailVerificationPromptController.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/NewPasswordController.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/PasswordController.php',
      6 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/PasswordResetLinkController.php',
      7 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/RegisteredUserController.php',
      8 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/VerifyEmailController.php',
      9 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/BillingController.php',
      10 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/BkashCallbackController.php',
      11 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/CheckoutController.php',
      12 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/SslcommerzCallbackController.php',
      13 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Customers/CustomerController.php',
      14 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Customers/MergeCustomerController.php',
      15 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/InventoryController.php',
      16 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/PurchaseOrderController.php',
      17 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/WarehouseController.php',
      18 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Members/AcceptInvitationController.php',
      19 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Members/InvitationController.php',
      20 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Members/MemberController.php',
      21 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Orders/OrderController.php',
      22 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Orders/OrderDocumentController.php',
      23 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Products/CategoryController.php',
      24 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Products/ProductController.php',
      25 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/ProfileController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Customers/CustomerController.php' => 
  array (
    'fileHash' => '1ee8a5645d7fbe34f004e607ce943cc55c4317301db52ab46a57222c628a097c',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Customers/MergeCustomerController.php' => 
  array (
    'fileHash' => '5300db87e0be6b6ebde1ff393b95e6a539a824681dfb3f0c8fa1b087ecf7f23a',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/InventoryController.php' => 
  array (
    'fileHash' => '34547ca84ef044528fad3160e74bf890583411c726e465e99b33b9907b9c72f0',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/PurchaseOrderController.php' => 
  array (
    'fileHash' => '302b87a5f0cc3934ec1433a09d66227eb55287bdaa575deabf8e2982b93a5e0a',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/WarehouseController.php' => 
  array (
    'fileHash' => 'c34d32763d5cf5ca849e1bfb924a9e7e20808166eea137947fc18b8af0de1084',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Members/AcceptInvitationController.php' => 
  array (
    'fileHash' => 'b5724e80b041cfc8dd70ee50efd39d6f8c978a6747dfaa52499377478e7827f4',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Members/InvitationController.php' => 
  array (
    'fileHash' => 'fb857e61f39316b71204a9c6a6039d43680fc59d8ba6cb781a4831d8064c55f3',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Members/MemberController.php' => 
  array (
    'fileHash' => 'a740f8855fc95604b67c49fdf99e9430f3c18c55d83387c16ba0b15885c65250',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Orders/OrderController.php' => 
  array (
    'fileHash' => '79cab20bfac1cb0a46e60a40bec47a278df73243aa7902588c0249b7baf98ff9',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Orders/OrderDocumentController.php' => 
  array (
    'fileHash' => 'd83dec12cf81cb7a6f66c3351893a6d5cf3aec63bdb523af5fac5539e8a1b49c',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Products/CategoryController.php' => 
  array (
    'fileHash' => '1b3f76afab65b6de39fe77fb90d4e9bdd24473e5f061fce1bce539622d6aaf07',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Products/ProductController.php' => 
  array (
    'fileHash' => '8c3e68f114dcf6237157697b265419ed2d32ef853381454c96a3847769089003',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/ProfileController.php' => 
  array (
    'fileHash' => '01586a456c9162ecf08234897b47ab29828e67b185e68983932ecc41a76ed355',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Middleware/EnsureUserIsActive.php' => 
  array (
    'fileHash' => 'a20183ed21b35da7fd8c125012ce79ad24f36d83455f6d4e9c6ad603603ed31b',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Middleware/SetCurrentTenant.php' => 
  array (
    'fileHash' => '47896b9f1a8c41e05af4fa3b66176398942825b5fea1e6d7878463e59f570bec',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Auth/LoginRequest.php' => 
  array (
    'fileHash' => 'd64740bf9748fcd0b33a14d72aa42ec2868f2579746b3e1701426006c7eaa6a3',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/AuthenticatedSessionController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Auth/RegisterRequest.php' => 
  array (
    'fileHash' => '1590fcec07510c47cba4bceedfc9f0eff3867f99b76aaa1c34c6a5e2d84c108c',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/RegisteredUserController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Billing/StartCheckoutRequest.php' => 
  array (
    'fileHash' => 'f1c2d255011cd6f7d2c755fa114c815741cd8dd8a26a858f059259ec98bc74de',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/CheckoutController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Customers/StoreCustomerRequest.php' => 
  array (
    'fileHash' => '9af9519abc8b719aaef0d4b8cbc7f739d6ce04b3e27213df4ba17219b2175cb1',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Customers/CustomerController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Customers/UpdateCustomerRequest.php' => 
  array (
    'fileHash' => 'a195fc53db7e38f43b982b2717065a55dedb950f64b2a1e5b78fe83f9b313dc5',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Customers/CustomerController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Inventory/AdjustStockRequest.php' => 
  array (
    'fileHash' => '793374b5eed0054b656ae75c062ac6136b33528f1af31493cbbdba307f6a1a97',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/InventoryController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Inventory/StorePurchaseOrderRequest.php' => 
  array (
    'fileHash' => '974040a4a0903c5a5a0ebcb4abad654a05cbff619365bfd798eb2c9001efb68e',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/PurchaseOrderController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Inventory/StoreWarehouseRequest.php' => 
  array (
    'fileHash' => '7d37dff42d9839482d58d8186184eb1705b38a238c53f2166618122be65d5537',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/WarehouseController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Inventory/TransferStockRequest.php' => 
  array (
    'fileHash' => '16cf4082649d2847c57dcb80163f3f9d278f553d4ed6f9a2328d55c44b5e794c',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/InventoryController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Members/AcceptInvitationRequest.php' => 
  array (
    'fileHash' => '914a5c6b882b0d4346b32b913f934a3f91ea2d68d1941755292ed38ced689bd5',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Members/AcceptInvitationController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Members/StoreInvitationRequest.php' => 
  array (
    'fileHash' => '2eb694d97c68566c72cae2457c708c055dd81a98a147c9a5e4d9d10b943babe9',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Members/InvitationController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Orders/StoreOrderRequest.php' => 
  array (
    'fileHash' => 'e8222da89ece63912368eb6abbc48c9c2fc700f46313371a3484c64d473da95a',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Orders/OrderController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Orders/TransitionOrderRequest.php' => 
  array (
    'fileHash' => '499f7d1e783a4ba74ce06b46a0b22e2378df038ebe44aec82876750ef0b5e3c7',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Orders/OrderController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Products/StoreProductRequest.php' => 
  array (
    'fileHash' => '0be863644eb661642fc75efb5513d236b789aabf45056b795dfad0b448368117',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Products/ProductController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Products/UpdateProductRequest.php' => 
  array (
    'fileHash' => '8cc94ff9c7ac4535dbba4bff501d5db64a7e7aa9674299a5069d40bd43d2f6d7',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Products/ProductController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/ProfileUpdateRequest.php' => 
  array (
    'fileHash' => '720b4e00a5f02025c8448fd8a3bac93eb0e55a64d5ff861581b6a00c26dfd871',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/ProfileController.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Mail/TenantInvitationMail.php' => 
  array (
    'fileHash' => 'adf604318ce6bf5362d7670d5586accfe38c7dc7fe8034f487ef9e155c1b97e5',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/InviteMember.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Category.php' => 
  array (
    'fileHash' => '2b47d6b894a3d6848225230082909a00c6113932274f5496ff3e32170c32231f',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Products/CategoryController.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Products/ProductController.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Product.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Concerns/BelongsToTenant.php' => 
  array (
    'fileHash' => '1d8048002c2a5eda30eca550a0aadd4c6d15304fe3deb41523e094157056479a',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/ActivateSubscription.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/CompleteInvoicePayment.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/StartCheckout.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/StartTrial.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Customers/FindOrCreateCustomer.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Customers/MergeCustomers.php',
      6 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/AdjustStock.php',
      7 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/CreatePurchaseOrder.php',
      8 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/RecalculateStock.php',
      9 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/ReceivePurchaseOrder.php',
      10 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/TransferStock.php',
      11 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/CreateOrder.php',
      12 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/TransitionOrderStatus.php',
      13 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Products/CreateProduct.php',
      14 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Products/UpdateProduct.php',
      15 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/AcceptInvitation.php',
      16 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/CreateTenant.php',
      17 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/InviteMember.php',
      18 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/ConfirmablePasswordController.php',
      19 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/EmailVerificationNotificationController.php',
      20 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/EmailVerificationPromptController.php',
      21 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/NewPasswordController.php',
      22 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/PasswordController.php',
      23 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/RegisteredUserController.php',
      24 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/VerifyEmailController.php',
      25 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/BillingController.php',
      26 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/CheckoutController.php',
      27 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/SslcommerzCallbackController.php',
      28 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Customers/CustomerController.php',
      29 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Customers/MergeCustomerController.php',
      30 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/InventoryController.php',
      31 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/PurchaseOrderController.php',
      32 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/WarehouseController.php',
      33 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Members/AcceptInvitationController.php',
      34 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Members/InvitationController.php',
      35 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Members/MemberController.php',
      36 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Orders/OrderController.php',
      37 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Orders/OrderDocumentController.php',
      38 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Products/CategoryController.php',
      39 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Products/ProductController.php',
      40 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/ProfileController.php',
      41 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Middleware/EnsureUserIsActive.php',
      42 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Middleware/SetCurrentTenant.php',
      43 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Auth/RegisterRequest.php',
      44 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Billing/StartCheckoutRequest.php',
      45 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Customers/StoreCustomerRequest.php',
      46 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Customers/UpdateCustomerRequest.php',
      47 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Inventory/AdjustStockRequest.php',
      48 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Inventory/StorePurchaseOrderRequest.php',
      49 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Inventory/StoreWarehouseRequest.php',
      50 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Inventory/TransferStockRequest.php',
      51 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Members/StoreInvitationRequest.php',
      52 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Orders/StoreOrderRequest.php',
      53 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Orders/TransitionOrderRequest.php',
      54 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Products/StoreProductRequest.php',
      55 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Products/UpdateProductRequest.php',
      56 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/ProfileUpdateRequest.php',
      57 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Mail/TenantInvitationMail.php',
      58 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Category.php',
      59 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Customer.php',
      60 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
      61 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/OrderItem.php',
      62 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Payment.php',
      63 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Plan.php',
      64 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Product.php',
      65 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/ProductVariant.php',
      66 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/PurchaseOrder.php',
      67 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/PurchaseOrderItem.php',
      68 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/StockLevel.php',
      69 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/StockMovement.php',
      70 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Subscription.php',
      71 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/SubscriptionInvoice.php',
      72 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Tenant.php',
      73 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/TenantInvitation.php',
      74 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/User.php',
      75 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Warehouse.php',
      76 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/CustomerPolicy.php',
      77 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/OrderPolicy.php',
      78 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/ProductPolicy.php',
      79 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/PurchaseOrderPolicy.php',
      80 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/TenantInvitationPolicy.php',
      81 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/UserPolicy.php',
      82 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/WarehousePolicy.php',
      83 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Providers/BillingServiceProvider.php',
      84 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Billing/UsageMeterService.php',
      85 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/BkashGateway.php',
      86 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/Contracts/PaymentGateway.php',
      87 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/SslcommerzGateway.php',
    ),
    'usedTraitDependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Category.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Customer.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/OrderItem.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Payment.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Product.php',
      6 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/ProductVariant.php',
      7 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/PurchaseOrder.php',
      8 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/StockLevel.php',
      9 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/StockMovement.php',
      10 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Subscription.php',
      11 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/SubscriptionInvoice.php',
      12 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/TenantInvitation.php',
      13 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/User.php',
      14 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Warehouse.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Customer.php' => 
  array (
    'fileHash' => 'd486db8090cca101484969925b59b4d6eb04da30814b7480da61b03555cbad0c',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Customers/FindOrCreateCustomer.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Customers/MergeCustomers.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/CreateOrder.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Customers/CustomerController.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Customers/MergeCustomerController.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Customers/StoreCustomerRequest.php',
      6 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Customers/UpdateCustomerRequest.php',
      7 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
      8 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/CustomerPolicy.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php' => 
  array (
    'fileHash' => '676628a6baeb721adc07c31833d06d4ec0b9c48f06366e07fd96c13789040569',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/CreateOrder.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/TransitionOrderStatus.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Customers/CustomerController.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Orders/OrderController.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Orders/OrderDocumentController.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Orders/StoreOrderRequest.php',
      6 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Orders/TransitionOrderRequest.php',
      7 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Customer.php',
      8 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/OrderItem.php',
      9 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/OrderPolicy.php',
      10 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Providers/BillingServiceProvider.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/OrderItem.php' => 
  array (
    'fileHash' => 'c920ab857cf0d854f7dfd7c10da70643debacbbce5eb1f3b8449beec1695dd6c',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/CreateOrder.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/TransitionOrderStatus.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Payment.php' => 
  array (
    'fileHash' => '423b9bf4bd0f64fc3c06367af1be8fc9f375b037f7b2edd22445faa6026722c2',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/CompleteInvoicePayment.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/StartCheckout.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/SslcommerzCallbackController.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/SubscriptionInvoice.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/BkashGateway.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/Contracts/PaymentGateway.php',
      6 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/SslcommerzGateway.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Plan.php' => 
  array (
    'fileHash' => 'e5d5a75078f26bed14d96894da1a28d1ba1d2f96e147523213e70cf2c15de799',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/StartCheckout.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/StartTrial.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/BillingController.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/CheckoutController.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Billing/StartCheckoutRequest.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Subscription.php',
      6 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/SubscriptionInvoice.php',
      7 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Billing/UsageMeterService.php',
      8 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/SslcommerzGateway.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Product.php' => 
  array (
    'fileHash' => '5bea9fe5cc06e3fb7543e5271c134aa1b23582641cf12b733e2082a26a74472a',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Products/CreateProduct.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Products/UpdateProduct.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Products/CategoryController.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Products/ProductController.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Products/StoreProductRequest.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Products/UpdateProductRequest.php',
      6 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Category.php',
      7 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/ProductVariant.php',
      8 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/ProductPolicy.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/ProductVariant.php' => 
  array (
    'fileHash' => 'd9d6d11ac124f59ae43f4c43ac05ab86c74d153c34bfe047eb0c49b2035afb6b',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/AdjustStock.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/ReceivePurchaseOrder.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/TransferStock.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/CreateOrder.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/TransitionOrderStatus.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Products/CreateProduct.php',
      6 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Products/UpdateProduct.php',
      7 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/InventoryController.php',
      8 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/PurchaseOrderController.php',
      9 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Orders/OrderController.php',
      10 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Products/StoreProductRequest.php',
      11 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Products/UpdateProductRequest.php',
      12 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/OrderItem.php',
      13 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Product.php',
      14 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/PurchaseOrderItem.php',
      15 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/StockLevel.php',
      16 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/StockMovement.php',
      17 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Providers/BillingServiceProvider.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/PurchaseOrder.php' => 
  array (
    'fileHash' => 'c562f0287fb9ba0b4a6e2c008d99b06f7bb14536444e37b73cc4b5af611e10bd',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/CreatePurchaseOrder.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/ReceivePurchaseOrder.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/PurchaseOrderController.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Inventory/StorePurchaseOrderRequest.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/PurchaseOrderItem.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/PurchaseOrderPolicy.php',
      6 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Providers/BillingServiceProvider.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/PurchaseOrderItem.php' => 
  array (
    'fileHash' => '69dfaa5c6035d1cee406ed88e7a90be8a4494dade107b2b44de821ae15c49a02',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/CreatePurchaseOrder.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/ReceivePurchaseOrder.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/PurchaseOrder.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Scopes/TenantScope.php' => 
  array (
    'fileHash' => '3aca110fd932cb4ff9a36a7cd9543cb91c18b2273ab57d84b68f562aa4f7af7b',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Category.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Customer.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/OrderItem.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Payment.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Product.php',
      6 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/ProductVariant.php',
      7 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/PurchaseOrder.php',
      8 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/StockLevel.php',
      9 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/StockMovement.php',
      10 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Subscription.php',
      11 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/SubscriptionInvoice.php',
      12 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/TenantInvitation.php',
      13 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/User.php',
      14 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Warehouse.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/StockLevel.php' => 
  array (
    'fileHash' => '8fb617071cb40b74227deff670414311088e5228661a25e2226bfb56a1a7c815',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/AdjustStock.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/RecalculateStock.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/InventoryController.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/ProductVariant.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Warehouse.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/StockMovement.php' => 
  array (
    'fileHash' => '4a690d7e498ed8b8ab67009c1edb1842b478de057812db700401dd8685fdae34',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/AdjustStock.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/RecalculateStock.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/ReceivePurchaseOrder.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/TransferStock.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/TransitionOrderStatus.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/InventoryController.php',
      6 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/ProductVariant.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Subscription.php' => 
  array (
    'fileHash' => 'aa657786ca97c59bae11d342b50a6920cf8015ab0159a46b7fbb0cfe52d19726',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/ActivateSubscription.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/CompleteInvoicePayment.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/StartTrial.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/RegisteredUserController.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/BillingController.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Plan.php',
      6 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Tenant.php',
      7 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Billing/UsageMeterService.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/SubscriptionInvoice.php' => 
  array (
    'fileHash' => '3505219476b27b6a7f6d048503db7a548db132515d7cae57a84e76b2685de691',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/ActivateSubscription.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/CompleteInvoicePayment.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/StartCheckout.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/BillingController.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/SslcommerzCallbackController.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Payment.php',
      6 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/BkashGateway.php',
      7 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/Contracts/PaymentGateway.php',
      8 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/SslcommerzGateway.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Tenant.php' => 
  array (
    'fileHash' => '58988897a506c4198376e237c09fe2ee6b9b802e9e7f5cb08a6059855e6db716',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/StartCheckout.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/StartTrial.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/CreatePurchaseOrder.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/CreateOrder.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Products/CreateProduct.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Products/UpdateProduct.php',
      6 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/AcceptInvitation.php',
      7 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/CreateTenant.php',
      8 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/InviteMember.php',
      9 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/SetupTenantRoles.php',
      10 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/RegisteredUserController.php',
      11 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/BillingController.php',
      12 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/CheckoutController.php',
      13 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Orders/OrderController.php',
      14 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Middleware/SetCurrentTenant.php',
      15 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Mail/TenantInvitationMail.php',
      16 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Category.php',
      17 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Customer.php',
      18 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
      19 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/OrderItem.php',
      20 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Payment.php',
      21 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Product.php',
      22 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/ProductVariant.php',
      23 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/PurchaseOrder.php',
      24 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/StockLevel.php',
      25 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/StockMovement.php',
      26 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Subscription.php',
      27 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/SubscriptionInvoice.php',
      28 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/TenantInvitation.php',
      29 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/User.php',
      30 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Warehouse.php',
      31 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Providers/BillingServiceProvider.php',
      32 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Billing/UsageMeterService.php',
      33 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/SslcommerzGateway.php',
      34 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Support/Tenancy/TenantContext.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/TenantInvitation.php' => 
  array (
    'fileHash' => '25582a5f8ed8bfbbeedadd246735bbf27526fe8eefe8ba8f9ed62f06496199b6',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/AcceptInvitation.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/InviteMember.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Members/AcceptInvitationController.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Members/InvitationController.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Members/MemberController.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Members/StoreInvitationRequest.php',
      6 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Mail/TenantInvitationMail.php',
      7 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Tenant.php',
      8 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/TenantInvitationPolicy.php',
      9 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Providers/BillingServiceProvider.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/User.php' => 
  array (
    'fileHash' => '86fbf7b1b8a4857b965eeff6854298664246662eb990ba4e9cf75898d846858e',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/CreatePurchaseOrder.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Products/CreateProduct.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Products/UpdateProduct.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/AcceptInvitation.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/CreateTenant.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/InviteMember.php',
      6 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/ConfirmablePasswordController.php',
      7 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/EmailVerificationNotificationController.php',
      8 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/EmailVerificationPromptController.php',
      9 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/NewPasswordController.php',
      10 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/PasswordController.php',
      11 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/RegisteredUserController.php',
      12 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/VerifyEmailController.php',
      13 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/CheckoutController.php',
      14 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Customers/CustomerController.php',
      15 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Customers/MergeCustomerController.php',
      16 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/InventoryController.php',
      17 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/PurchaseOrderController.php',
      18 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Members/AcceptInvitationController.php',
      19 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Members/InvitationController.php',
      20 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Members/MemberController.php',
      21 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Orders/OrderController.php',
      22 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Products/CategoryController.php',
      23 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Products/ProductController.php',
      24 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/ProfileController.php',
      25 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Middleware/EnsureUserIsActive.php',
      26 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Middleware/SetCurrentTenant.php',
      27 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Auth/RegisterRequest.php',
      28 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Billing/StartCheckoutRequest.php',
      29 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Customers/StoreCustomerRequest.php',
      30 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Customers/UpdateCustomerRequest.php',
      31 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Inventory/AdjustStockRequest.php',
      32 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Inventory/StorePurchaseOrderRequest.php',
      33 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Inventory/StoreWarehouseRequest.php',
      34 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Inventory/TransferStockRequest.php',
      35 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Members/StoreInvitationRequest.php',
      36 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Orders/StoreOrderRequest.php',
      37 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Orders/TransitionOrderRequest.php',
      38 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Products/StoreProductRequest.php',
      39 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Products/UpdateProductRequest.php',
      40 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/ProfileUpdateRequest.php',
      41 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
      42 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Tenant.php',
      43 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/TenantInvitation.php',
      44 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/CustomerPolicy.php',
      45 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/OrderPolicy.php',
      46 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/ProductPolicy.php',
      47 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/PurchaseOrderPolicy.php',
      48 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/TenantInvitationPolicy.php',
      49 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/UserPolicy.php',
      50 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/WarehousePolicy.php',
      51 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Providers/BillingServiceProvider.php',
      52 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/SslcommerzGateway.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Warehouse.php' => 
  array (
    'fileHash' => '874ea95f2f458bffc7db38034f5b3c5f29bbde41033e66f537e4239ffefe22f9',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/AdjustStock.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/ReceivePurchaseOrder.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/TransferStock.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/TransitionOrderStatus.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/CreateTenant.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/InventoryController.php',
      6 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/PurchaseOrderController.php',
      7 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/WarehouseController.php',
      8 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Orders/OrderController.php',
      9 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Inventory/StoreWarehouseRequest.php',
      10 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
      11 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/PurchaseOrder.php',
      12 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/StockLevel.php',
      13 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/StockMovement.php',
      14 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/WarehousePolicy.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/CustomerPolicy.php' => 
  array (
    'fileHash' => 'f84338c0926fd82d7763e96888fd3500ddedb6b868ac683bbbffb8a3797b7e32',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/OrderPolicy.php' => 
  array (
    'fileHash' => '2e4b1e370009c045ba97debd6df8e3b69dac228a9db914e59db496842cc070c6',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/ProductPolicy.php' => 
  array (
    'fileHash' => 'b6398c6259ab0878bd6b89613b6372014d9f1e9b8a1e818dc579812de88fcb4b',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/PurchaseOrderPolicy.php' => 
  array (
    'fileHash' => '438ac32536059f301cb1eac73c732b4ae07897b48a68dddfdaa40da235798004',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/TenantInvitationPolicy.php' => 
  array (
    'fileHash' => '435b2bd87adceece8e7f6112fdd5d1319602e6c61db713cb9faeca2e6d6dfc30',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/UserPolicy.php' => 
  array (
    'fileHash' => 'b44e44748680ccec3f73a20b426ab988ea678a153359c3d4d9a1ec7c550ae48a',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/WarehousePolicy.php' => 
  array (
    'fileHash' => '7178258eea6c576bb779937888501768c42ed24a64e1234c00ac0f56e927282a',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Providers/AppServiceProvider.php' => 
  array (
    'fileHash' => '3689488ec5d856e23d2f8a4f90d5c9c66ff687018f97c0f72ba56e688e510e21',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Providers/BillingServiceProvider.php' => 
  array (
    'fileHash' => '9463134b3b768112cd78694c53da3db987ff1f08c8a50a9f21bf5f6d51603302',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Providers/HorizonServiceProvider.php' => 
  array (
    'fileHash' => '2552d1f0844bf11e64ab6c68c357d71d32f980cadfdf2553c7727d563c3bfb77',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Rules/BangladeshiPhone.php' => 
  array (
    'fileHash' => '3c1b115fc63b7c5459a462b9ac39e76c5b8783b2d28c3eefe4bc2108a8889f85',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Customers/FindOrCreateCustomer.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Customers/StoreCustomerRequest.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Customers/UpdateCustomerRequest.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Orders/StoreOrderRequest.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Billing/PlanLimitExceededException.php' => 
  array (
    'fileHash' => 'ab7d59f477ee29dd4504a9c09dc320d704f58f105978f1d2ff056872b9a09f3a',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/CreatePurchaseOrder.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/CreateOrder.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Products/CreateProduct.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Products/UpdateProduct.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/InviteMember.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Billing/UsageMeterService.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Billing/UsageMeterService.php' => 
  array (
    'fileHash' => '58937e3473d8ade45197c2db0fd7110b33b99efb4d1e66e792eb7e030b61557b',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/CreatePurchaseOrder.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/CreateOrder.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Products/CreateProduct.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Products/UpdateProduct.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/InviteMember.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/BillingController.php',
      6 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Providers/BillingServiceProvider.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Inventory/InsufficientStockException.php' => 
  array (
    'fileHash' => '3f2857f5ca1e46c4ff8c3fb3a2f4946ce867d90bef8c15d8cb3519e37db7c132',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/AdjustStock.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/TransferStock.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/TransitionOrderStatus.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Orders/InvalidOrderTransitionException.php' => 
  array (
    'fileHash' => '4d96241823222aaf1d4580239a1b482ba4151c9418f12bdbb09cc46b4a066bfe',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/TransitionOrderStatus.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/BkashGateway.php' => 
  array (
    'fileHash' => 'fa46e16c2a8e866840767eaed36fbef1ae708a5d7499099df54697f2ed187edb',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Providers/BillingServiceProvider.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/PaymentManager.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/Contracts/PaymentGateway.php' => 
  array (
    'fileHash' => '08099c1e8121c3910ff732da7ea91309b669c3b15da3eae0de0fcd5a75f1da1d',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/StartCheckout.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/BkashCallbackController.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/SslcommerzCallbackController.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Providers/BillingServiceProvider.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/BkashGateway.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/PaymentManager.php',
      6 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/SslcommerzGateway.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/PaymentGatewayException.php' => 
  array (
    'fileHash' => 'f75a32a65819bf636d8bdd928be66e8b90cc31fae75acf2bfd530cec046dd497',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/CheckoutController.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/BkashGateway.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/SslcommerzGateway.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/PaymentManager.php' => 
  array (
    'fileHash' => '96cd6a9cc9ec1e14788c452b003fe24a3002c3e05d30ba298f777eb00d79c43a',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/StartCheckout.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/BillingController.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/BkashCallbackController.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/SslcommerzCallbackController.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Billing/StartCheckoutRequest.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Providers/BillingServiceProvider.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/PaymentResult.php' => 
  array (
    'fileHash' => 'b08e4bfdacf871847a0a8fd511730e651b740261e067ac0b0a1e798418b9de3a',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/CompleteInvoicePayment.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/BkashCallbackController.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/SslcommerzCallbackController.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/BkashGateway.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/Contracts/PaymentGateway.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/SslcommerzGateway.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/RefundResult.php' => 
  array (
    'fileHash' => '1e77472aa2d84256110faa166e8a4a4d926ad35e8be251ae5aa11e88ef7deffe',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/BkashGateway.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/Contracts/PaymentGateway.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/SslcommerzGateway.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/SslcommerzGateway.php' => 
  array (
    'fileHash' => 'f05a554da8863c268f89af969a705bc9940b1e4b44fbf80c069ae027eea843e5',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Providers/BillingServiceProvider.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/PaymentManager.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Support/Tenancy/TenantContext.php' => 
  array (
    'fileHash' => '4664f7740b2cc87f21dcae820037964d9784606e336e1a6ecccbda0598d61b7e',
    'dependentFiles' => 
    array (
      0 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/AcceptInvitation.php',
      1 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/CreateTenant.php',
      2 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/SetupTenantRoles.php',
      3 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/BillingController.php',
      4 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Middleware/SetCurrentTenant.php',
      5 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Category.php',
      6 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Customer.php',
      7 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php',
      8 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/OrderItem.php',
      9 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Payment.php',
      10 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Product.php',
      11 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/ProductVariant.php',
      12 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/PurchaseOrder.php',
      13 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Scopes/TenantScope.php',
      14 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/StockLevel.php',
      15 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/StockMovement.php',
      16 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Subscription.php',
      17 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/SubscriptionInvoice.php',
      18 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/TenantInvitation.php',
      19 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/User.php',
      20 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Warehouse.php',
      21 => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Providers/AppServiceProvider.php',
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/View/Components/AppLayout.php' => 
  array (
    'fileHash' => 'c57c4ac36e5603ca09b66674a3a01b427528948ecf1f7a93d06d52818d9319b5',
    'dependentFiles' => 
    array (
    ),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/View/Components/GuestLayout.php' => 
  array (
    'fileHash' => '35663740cd39dc5f726b24e402babb41d0af62e09567c0e717235586fa3d9f80',
    'dependentFiles' => 
    array (
    ),
  ),
),
	'packageDependencies' => array (
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Controller.php' => 
  array (
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/User.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Providers/AppServiceProvider.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'psr/container',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Providers/HorizonServiceProvider.php' => 
  array (
    0 => 'laravel/horizon',
    1 => 'laravel/framework',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/AcceptInvitation.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'spatie/laravel-permission',
    2 => 'nesbot/carbon',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/CreateTenant.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/InviteMember.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'spatie/laravel-permission',
    2 => 'nesbot/carbon',
    3 => 'symfony/mailer',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/SetupTenantRoles.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Enums/TenantRole.php' => 
  array (
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/AuthenticatedSessionController.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/ConfirmablePasswordController.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/EmailVerificationNotificationController.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/EmailVerificationPromptController.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/NewPasswordController.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/PasswordController.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/PasswordResetLinkController.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/RegisteredUserController.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/VerifyEmailController.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Members/AcceptInvitationController.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
    3 => 'nesbot/carbon',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Members/InvitationController.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Members/MemberController.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'spatie/laravel-permission',
    2 => 'nesbot/carbon',
    3 => 'symfony/http-foundation',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/ProfileController.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Middleware/EnsureUserIsActive.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Middleware/SetCurrentTenant.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Auth/LoginRequest.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Auth/RegisterRequest.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Members/AcceptInvitationRequest.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Members/StoreInvitationRequest.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/ProfileUpdateRequest.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Mail/TenantInvitationMail.php' => 
  array (
    0 => 'laravel/framework',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Concerns/BelongsToTenant.php' => 
  array (
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Scopes/TenantScope.php' => 
  array (
    0 => 'laravel/framework',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Tenant.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/TenantInvitation.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'spatie/laravel-permission',
    2 => 'nesbot/carbon',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/TenantInvitationPolicy.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/UserPolicy.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Support/Tenancy/TenantContext.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/View/Components/AppLayout.php' => 
  array (
    0 => 'laravel/framework',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/View/Components/GuestLayout.php' => 
  array (
    0 => 'laravel/framework',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/ActivateSubscription.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'nesbot/carbon',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/CompleteInvoicePayment.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'nesbot/carbon',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/StartCheckout.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/uid',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/StartTrial.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'nesbot/carbon',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Enums/InvoiceStatus.php' => 
  array (
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Enums/PaymentStatus.php' => 
  array (
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Enums/SubscriptionStatus.php' => 
  array (
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/BillingController.php' => 
  array (
    0 => 'laravel/framework',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/BkashCallbackController.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/CheckoutController.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/SslcommerzCallbackController.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Billing/StartCheckoutRequest.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Payment.php' => 
  array (
    0 => 'laravel/framework',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Plan.php' => 
  array (
    0 => 'laravel/framework',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Subscription.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'nesbot/carbon',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/SubscriptionInvoice.php' => 
  array (
    0 => 'laravel/framework',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Providers/BillingServiceProvider.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'psr/container',
    2 => 'spatie/laravel-permission',
    3 => 'nesbot/carbon',
    4 => 'spatie/laravel-activitylog',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Billing/PlanLimitExceededException.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Billing/UsageMeterService.php' => 
  array (
    0 => 'laravel/framework',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/BkashGateway.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'nesbot/carbon',
    2 => 'psr/simple-cache',
    3 => 'symfony/http-foundation',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/Contracts/PaymentGateway.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/PaymentGatewayException.php' => 
  array (
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/PaymentManager.php' => 
  array (
    0 => 'laravel/framework',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/PaymentResult.php' => 
  array (
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/RefundResult.php' => 
  array (
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/SslcommerzGateway.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'spatie/laravel-permission',
    2 => 'symfony/http-foundation',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/AdjustStock.php' => 
  array (
    0 => 'laravel/framework',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/CreatePurchaseOrder.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'spatie/laravel-permission',
    2 => 'symfony/uid',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/RecalculateStock.php' => 
  array (
    0 => 'laravel/framework',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/ReceivePurchaseOrder.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'nesbot/carbon',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/TransferStock.php' => 
  array (
    0 => 'laravel/framework',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Products/CreateProduct.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'spatie/laravel-permission',
    2 => 'symfony/http-foundation',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Products/UpdateProduct.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'spatie/laravel-permission',
    2 => 'symfony/http-foundation',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Enums/PurchaseOrderStatus.php' => 
  array (
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Enums/StockMovementType.php' => 
  array (
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/InventoryController.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/PurchaseOrderController.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/WarehouseController.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Products/CategoryController.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Products/ProductController.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Inventory/AdjustStockRequest.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Inventory/StorePurchaseOrderRequest.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Inventory/StoreWarehouseRequest.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Inventory/TransferStockRequest.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Products/StoreProductRequest.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Products/UpdateProductRequest.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Category.php' => 
  array (
    0 => 'laravel/framework',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Product.php' => 
  array (
    0 => 'laravel/framework',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/ProductVariant.php' => 
  array (
    0 => 'laravel/framework',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/PurchaseOrder.php' => 
  array (
    0 => 'laravel/framework',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/PurchaseOrderItem.php' => 
  array (
    0 => 'laravel/framework',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/StockLevel.php' => 
  array (
    0 => 'laravel/framework',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/StockMovement.php' => 
  array (
    0 => 'laravel/framework',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Warehouse.php' => 
  array (
    0 => 'laravel/framework',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/ProductPolicy.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/PurchaseOrderPolicy.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/WarehousePolicy.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Inventory/InsufficientStockException.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Customers/FindOrCreateCustomer.php' => 
  array (
    0 => 'laravel/framework',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Customers/MergeCustomers.php' => 
  array (
    0 => 'laravel/framework',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Customers/CustomerController.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
    3 => 'spatie/laravel-activitylog',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Customers/MergeCustomerController.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Customers/StoreCustomerRequest.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Customers/UpdateCustomerRequest.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Customer.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'spatie/laravel-activitylog',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/CustomerPolicy.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Rules/BangladeshiPhone.php' => 
  array (
    0 => 'laravel/framework',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/CreateOrder.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'spatie/laravel-activitylog',
    2 => 'nesbot/carbon',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/TransitionOrderStatus.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'spatie/laravel-activitylog',
    2 => 'nesbot/carbon',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Enums/OrderChannel.php' => 
  array (
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Enums/OrderStatus.php' => 
  array (
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Enums/PaymentMethod.php' => 
  array (
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Orders/OrderController.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-activitylog',
    3 => 'spatie/laravel-permission',
    4 => 'nesbot/carbon',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Orders/OrderDocumentController.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'spatie/laravel-activitylog',
    2 => 'symfony/http-foundation',
    3 => 'barryvdh/laravel-dompdf',
    4 => 'dompdf/dompdf',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Orders/StoreOrderRequest.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-permission',
    3 => 'spatie/laravel-activitylog',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Orders/TransitionOrderRequest.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
    2 => 'spatie/laravel-activitylog',
    3 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'spatie/laravel-activitylog',
    2 => 'spatie/laravel-permission',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/OrderItem.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'spatie/laravel-activitylog',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/OrderPolicy.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'spatie/laravel-permission',
    2 => 'spatie/laravel-activitylog',
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Orders/InvalidOrderTransitionException.php' => 
  array (
    0 => 'laravel/framework',
    1 => 'symfony/http-foundation',
  ),
),
	'exportedNodesCallback' => static function (): array { return array (
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/ActivateSubscription.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Actions\\Billing\\ActivateSubscription',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'handle',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Activate the subscription paid for by the invoice: supersede any
     * current subscription and start a fresh paid period.
     */',
             'namespace' => 'App\\Actions\\Billing',
             'uses' => 
            array (
              'subscriptionstatus' => 'App\\Enums\\SubscriptionStatus',
              'subscription' => 'App\\Models\\Subscription',
              'subscriptioninvoice' => 'App\\Models\\SubscriptionInvoice',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'App\\Models\\Subscription',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'invoice',
               'type' => 'App\\Models\\SubscriptionInvoice',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/CompleteInvoicePayment.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Actions\\Billing\\CompleteInvoicePayment',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => '__construct',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => NULL,
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'activateSubscription',
               'type' => 'App\\Actions\\Billing\\ActivateSubscription',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 2,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'handle',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Settle an invoice from a verified gateway result. Idempotent: replaying
     * the same (or another) successful callback for a paid invoice is a no-op.
     *
     * Returns true when the invoice is paid (now or previously).
     */',
             'namespace' => 'App\\Actions\\Billing',
             'uses' => 
            array (
              'invoicestatus' => 'App\\Enums\\InvoiceStatus',
              'paymentstatus' => 'App\\Enums\\PaymentStatus',
              'payment' => 'App\\Models\\Payment',
              'subscriptioninvoice' => 'App\\Models\\SubscriptionInvoice',
              'paymentresult' => 'App\\Services\\Payments\\PaymentResult',
              'db' => 'Illuminate\\Support\\Facades\\DB',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'gateway',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'result',
               'type' => 'App\\Services\\Payments\\PaymentResult',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'resolveInvoice',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Find the invoice by merchant reference, falling back to the gateway\'s
     * payment id (e.g. a bKash cancel callback carries only the paymentID).
     */',
             'namespace' => 'App\\Actions\\Billing',
             'uses' => 
            array (
              'invoicestatus' => 'App\\Enums\\InvoiceStatus',
              'paymentstatus' => 'App\\Enums\\PaymentStatus',
              'payment' => 'App\\Models\\Payment',
              'subscriptioninvoice' => 'App\\Models\\SubscriptionInvoice',
              'paymentresult' => 'App\\Services\\Payments\\PaymentResult',
              'db' => 'Illuminate\\Support\\Facades\\DB',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => '?App\\Models\\SubscriptionInvoice',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'gateway',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'result',
               'type' => 'App\\Services\\Payments\\PaymentResult',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/StartCheckout.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Actions\\Billing\\StartCheckout',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => '__construct',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => NULL,
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'payments',
               'type' => 'App\\Services\\Payments\\PaymentManager',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 2,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'handle',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Create a pending invoice + payment for the plan and return the
     * hosted-checkout URL to redirect the user to.
     */',
             'namespace' => 'App\\Actions\\Billing',
             'uses' => 
            array (
              'paymentstatus' => 'App\\Enums\\PaymentStatus',
              'payment' => 'App\\Models\\Payment',
              'plan' => 'App\\Models\\Plan',
              'subscriptioninvoice' => 'App\\Models\\SubscriptionInvoice',
              'tenant' => 'App\\Models\\Tenant',
              'paymentmanager' => 'App\\Services\\Payments\\PaymentManager',
              'str' => 'Illuminate\\Support\\Str',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'tenant',
               'type' => 'App\\Models\\Tenant',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'plan',
               'type' => 'App\\Models\\Plan',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            2 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'gateway',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Billing/StartTrial.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Actions\\Billing\\StartTrial',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'handle',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Start the standard trial for a newly registered tenant.
     *
     * Returns null when the trial plan is not present (e.g. plans not seeded
     * in a bare environment); the tenant simply has no subscription then.
     */',
             'namespace' => 'App\\Actions\\Billing',
             'uses' => 
            array (
              'subscriptionstatus' => 'App\\Enums\\SubscriptionStatus',
              'plan' => 'App\\Models\\Plan',
              'subscription' => 'App\\Models\\Subscription',
              'tenant' => 'App\\Models\\Tenant',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => '?App\\Models\\Subscription',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'tenant',
               'type' => 'App\\Models\\Tenant',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Customers/FindOrCreateCustomer.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Actions\\Customers\\FindOrCreateCustomer',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'handle',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Find a customer by (normalized) phone within the tenant or create one.
     * When the customer already exists, provided fields fill in blanks only —
     * an existing profile is never silently overwritten.
     *
     * @param  array<string, mixed>  $attributes
     */',
             'namespace' => 'App\\Actions\\Customers',
             'uses' => 
            array (
              'customer' => 'App\\Models\\Customer',
              'bangladeshiphone' => 'App\\Rules\\BangladeshiPhone',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'App\\Models\\Customer',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'tenantId',
               'type' => 'int',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'phone',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            2 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'attributes',
               'type' => 'array',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => true,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Customers/MergeCustomers.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Actions\\Customers\\MergeCustomers',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'handle',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Merge a duplicate customer into the primary: union tags, concatenate
     * notes, fill blank profile fields, reassign related records, then delete
     * the duplicate.
     */',
             'namespace' => 'App\\Actions\\Customers',
             'uses' => 
            array (
              'customer' => 'App\\Models\\Customer',
              'db' => 'Illuminate\\Support\\Facades\\DB',
              'invalidargumentexception' => 'InvalidArgumentException',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'App\\Models\\Customer',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'primary',
               'type' => 'App\\Models\\Customer',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'duplicate',
               'type' => 'App\\Models\\Customer',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'reassignRelations',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Point records owned by the duplicate at the primary. Extended as new
     * customer-owned models are added (orders reassign here since M5).
     */',
             'namespace' => 'App\\Actions\\Customers',
             'uses' => 
            array (
              'customer' => 'App\\Models\\Customer',
              'db' => 'Illuminate\\Support\\Facades\\DB',
              'invalidargumentexception' => 'InvalidArgumentException',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'primary',
               'type' => 'App\\Models\\Customer',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'duplicate',
               'type' => 'App\\Models\\Customer',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'customerOwnedTables',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<int, string>
     */',
             'namespace' => 'App\\Actions\\Customers',
             'uses' => 
            array (
              'customer' => 'App\\Models\\Customer',
              'db' => 'Illuminate\\Support\\Facades\\DB',
              'invalidargumentexception' => 'InvalidArgumentException',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/AdjustStock.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Actions\\Inventory\\AdjustStock',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'handle',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Apply a signed stock change to a variant in a warehouse, writing the
     * ledger row and the cached level atomically. Stock can never go negative.
     *
     * @throws InsufficientStockException
     */',
             'namespace' => 'App\\Actions\\Inventory',
             'uses' => 
            array (
              'stockmovementtype' => 'App\\Enums\\StockMovementType',
              'productvariant' => 'App\\Models\\ProductVariant',
              'stocklevel' => 'App\\Models\\StockLevel',
              'stockmovement' => 'App\\Models\\StockMovement',
              'warehouse' => 'App\\Models\\Warehouse',
              'insufficientstockexception' => 'App\\Services\\Inventory\\InsufficientStockException',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'db' => 'Illuminate\\Support\\Facades\\DB',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'App\\Models\\StockMovement',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'variant',
               'type' => 'App\\Models\\ProductVariant',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'warehouse',
               'type' => 'App\\Models\\Warehouse',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            2 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'quantity',
               'type' => 'int',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            3 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'type',
               'type' => 'App\\Enums\\StockMovementType',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            4 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'reference',
               'type' => '?Illuminate\\Database\\Eloquent\\Model',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => true,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            5 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'note',
               'type' => '?string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => true,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            6 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'userId',
               'type' => '?int',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => true,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/CreatePurchaseOrder.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Actions\\Inventory\\CreatePurchaseOrder',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => '__construct',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => NULL,
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'meters',
               'type' => 'App\\Services\\Billing\\UsageMeterService',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 2,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'handle',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @param  array{warehouse_id: int, supplier_name: string, notes?: ?string, items: array<int, array<string, mixed>>}  $data
     *
     * @throws PlanLimitExceededException
     */',
             'namespace' => 'App\\Actions\\Inventory',
             'uses' => 
            array (
              'purchaseorder' => 'App\\Models\\PurchaseOrder',
              'user' => 'App\\Models\\User',
              'planlimitexceededexception' => 'App\\Services\\Billing\\PlanLimitExceededException',
              'usagemeterservice' => 'App\\Services\\Billing\\UsageMeterService',
              'db' => 'Illuminate\\Support\\Facades\\DB',
              'str' => 'Illuminate\\Support\\Str',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'App\\Models\\PurchaseOrder',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'data',
               'type' => 'array',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/RecalculateStock.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Actions\\Inventory\\RecalculateStock',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'handle',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Rebuild a cached stock level from the ledger (the source of truth).
     */',
             'namespace' => 'App\\Actions\\Inventory',
             'uses' => 
            array (
              'stocklevel' => 'App\\Models\\StockLevel',
              'stockmovement' => 'App\\Models\\StockMovement',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'int',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'level',
               'type' => 'App\\Models\\StockLevel',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/ReceivePurchaseOrder.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Actions\\Inventory\\ReceivePurchaseOrder',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => '__construct',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => NULL,
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'adjustStock',
               'type' => 'App\\Actions\\Inventory\\AdjustStock',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 2,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'handle',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Receive an ordered PO: increments stock for every line item exactly once.
     */',
             'namespace' => 'App\\Actions\\Inventory',
             'uses' => 
            array (
              'purchaseorderstatus' => 'App\\Enums\\PurchaseOrderStatus',
              'stockmovementtype' => 'App\\Enums\\StockMovementType',
              'purchaseorder' => 'App\\Models\\PurchaseOrder',
              'warehouse' => 'App\\Models\\Warehouse',
              'db' => 'Illuminate\\Support\\Facades\\DB',
              'invalidargumentexception' => 'InvalidArgumentException',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'purchaseOrder',
               'type' => 'App\\Models\\PurchaseOrder',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'userId',
               'type' => '?int',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => true,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Inventory/TransferStock.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Actions\\Inventory\\TransferStock',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => '__construct',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => NULL,
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'adjustStock',
               'type' => 'App\\Actions\\Inventory\\AdjustStock',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 2,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'handle',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Move stock between warehouses atomically: both ledger rows (out + in)
     * commit together or not at all.
     *
     * @throws InsufficientStockException
     */',
             'namespace' => 'App\\Actions\\Inventory',
             'uses' => 
            array (
              'stockmovementtype' => 'App\\Enums\\StockMovementType',
              'productvariant' => 'App\\Models\\ProductVariant',
              'warehouse' => 'App\\Models\\Warehouse',
              'insufficientstockexception' => 'App\\Services\\Inventory\\InsufficientStockException',
              'db' => 'Illuminate\\Support\\Facades\\DB',
              'invalidargumentexception' => 'InvalidArgumentException',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'variant',
               'type' => 'App\\Models\\ProductVariant',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'from',
               'type' => 'App\\Models\\Warehouse',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            2 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'to',
               'type' => 'App\\Models\\Warehouse',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            3 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'quantity',
               'type' => 'int',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            4 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'note',
               'type' => '?string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => true,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            5 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'userId',
               'type' => '?int',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => true,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/CreateOrder.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Actions\\Orders\\CreateOrder',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => '__construct',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => NULL,
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'meters',
               'type' => 'App\\Services\\Billing\\UsageMeterService',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 2,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'findOrCreateCustomer',
               'type' => 'App\\Actions\\Customers\\FindOrCreateCustomer',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 2,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'handle',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Create a pending order for a tenant. Customer is found-or-created by
     * phone. Items reference variants (price defaults to the variant\'s) or
     * are free-form lines (connector items without a matching SKU).
     *
     * @param array{
     *     customer: array<string, mixed>,
     *     items: array<int, array<string, mixed>>,
     *     warehouse_id: int,
     *     channel?: OrderChannel,
     *     external_ref?: ?string,
     *     assignee_id?: ?int,
     *     payment_method?: string,
     *     delivery_charge_paisa?: int,
     *     discount_paisa?: int,
     *     notes?: ?string,
     *     source_ip?: ?string,
     * } $data
     *
     * @throws PlanLimitExceededException
     */',
             'namespace' => 'App\\Actions\\Orders',
             'uses' => 
            array (
              'findorcreatecustomer' => 'App\\Actions\\Customers\\FindOrCreateCustomer',
              'orderchannel' => 'App\\Enums\\OrderChannel',
              'orderstatus' => 'App\\Enums\\OrderStatus',
              'paymentmethod' => 'App\\Enums\\PaymentMethod',
              'order' => 'App\\Models\\Order',
              'productvariant' => 'App\\Models\\ProductVariant',
              'tenant' => 'App\\Models\\Tenant',
              'planlimitexceededexception' => 'App\\Services\\Billing\\PlanLimitExceededException',
              'usagemeterservice' => 'App\\Services\\Billing\\UsageMeterService',
              'db' => 'Illuminate\\Support\\Facades\\DB',
              'str' => 'Illuminate\\Support\\Str',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'App\\Models\\Order',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'tenant',
               'type' => 'App\\Models\\Tenant',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'data',
               'type' => 'array',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'uniqueOrderNumber',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'tenantId',
               'type' => 'int',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Orders/TransitionOrderStatus.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Actions\\Orders\\TransitionOrderStatus',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => '__construct',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => NULL,
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'adjustStock',
               'type' => 'App\\Actions\\Inventory\\AdjustStock',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 2,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'handle',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Move an order through its state machine, applying stock side effects:
     *
     * - pending → approved: stock is reserved (sale movements, decrement)
     * - cancel after approval: stock restored to the order\'s warehouse
     * - shipped/delivered → returned: stock restored to a chosen warehouse
     *
     * @throws InvalidOrderTransitionException
     * @throws InsufficientStockException
     */',
             'namespace' => 'App\\Actions\\Orders',
             'uses' => 
            array (
              'adjuststock' => 'App\\Actions\\Inventory\\AdjustStock',
              'orderstatus' => 'App\\Enums\\OrderStatus',
              'stockmovementtype' => 'App\\Enums\\StockMovementType',
              'order' => 'App\\Models\\Order',
              'warehouse' => 'App\\Models\\Warehouse',
              'insufficientstockexception' => 'App\\Services\\Inventory\\InsufficientStockException',
              'invalidordertransitionexception' => 'App\\Services\\Orders\\InvalidOrderTransitionException',
              'db' => 'Illuminate\\Support\\Facades\\DB',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'App\\Models\\Order',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'order',
               'type' => 'App\\Models\\Order',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'target',
               'type' => 'App\\Enums\\OrderStatus',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            2 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'restoreWarehouse',
               'type' => '?App\\Models\\Warehouse',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => true,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            3 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'userId',
               'type' => '?int',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => true,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'moveStock',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Apply a signed multiple of every stocked line item to a warehouse.
     */',
             'namespace' => 'App\\Actions\\Orders',
             'uses' => 
            array (
              'adjuststock' => 'App\\Actions\\Inventory\\AdjustStock',
              'orderstatus' => 'App\\Enums\\OrderStatus',
              'stockmovementtype' => 'App\\Enums\\StockMovementType',
              'order' => 'App\\Models\\Order',
              'warehouse' => 'App\\Models\\Warehouse',
              'insufficientstockexception' => 'App\\Services\\Inventory\\InsufficientStockException',
              'invalidordertransitionexception' => 'App\\Services\\Orders\\InvalidOrderTransitionException',
              'db' => 'Illuminate\\Support\\Facades\\DB',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'order',
               'type' => 'App\\Models\\Order',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'direction',
               'type' => 'int',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            2 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'type',
               'type' => 'App\\Enums\\StockMovementType',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            3 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'warehouse',
               'type' => 'App\\Models\\Warehouse',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            4 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'userId',
               'type' => '?int',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Products/CreateProduct.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Actions\\Products\\CreateProduct',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => '__construct',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => NULL,
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'meters',
               'type' => 'App\\Services\\Billing\\UsageMeterService',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 2,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'handle',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @param  array{name: string, description?: ?string, category_id?: ?int, variants: array<int, array<string, mixed>>}  $data
     *
     * @throws PlanLimitExceededException
     */',
             'namespace' => 'App\\Actions\\Products',
             'uses' => 
            array (
              'product' => 'App\\Models\\Product',
              'user' => 'App\\Models\\User',
              'planlimitexceededexception' => 'App\\Services\\Billing\\PlanLimitExceededException',
              'usagemeterservice' => 'App\\Services\\Billing\\UsageMeterService',
              'uploadedfile' => 'Illuminate\\Http\\UploadedFile',
              'db' => 'Illuminate\\Support\\Facades\\DB',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'App\\Models\\Product',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'data',
               'type' => 'array',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            2 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'image',
               'type' => '?Illuminate\\Http\\UploadedFile',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => true,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Products/UpdateProduct.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Actions\\Products\\UpdateProduct',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => '__construct',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => NULL,
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'meters',
               'type' => 'App\\Services\\Billing\\UsageMeterService',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 2,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'handle',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Update the product and sync variants: rows with an id are updated,
     * rows without are created (metered), and existing variants missing
     * from the payload are deactivated (never deleted — ledger history).
     *
     * @param  array<string, mixed>  $data
     *
     * @throws PlanLimitExceededException
     */',
             'namespace' => 'App\\Actions\\Products',
             'uses' => 
            array (
              'product' => 'App\\Models\\Product',
              'user' => 'App\\Models\\User',
              'planlimitexceededexception' => 'App\\Services\\Billing\\PlanLimitExceededException',
              'usagemeterservice' => 'App\\Services\\Billing\\UsageMeterService',
              'uploadedfile' => 'Illuminate\\Http\\UploadedFile',
              'db' => 'Illuminate\\Support\\Facades\\DB',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'App\\Models\\Product',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'product',
               'type' => 'App\\Models\\Product',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            2 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'data',
               'type' => 'array',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            3 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'image',
               'type' => '?Illuminate\\Http\\UploadedFile',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => true,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/AcceptInvitation.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Actions\\Tenancy\\AcceptInvitation',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'handle',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @param  array{name: string, password: string}  $details
     */',
             'namespace' => 'App\\Actions\\Tenancy',
             'uses' => 
            array (
              'tenantinvitation' => 'App\\Models\\TenantInvitation',
              'user' => 'App\\Models\\User',
              'tenantcontext' => 'App\\Support\\Tenancy\\TenantContext',
              'db' => 'Illuminate\\Support\\Facades\\DB',
              'hash' => 'Illuminate\\Support\\Facades\\Hash',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'App\\Models\\User',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'invitation',
               'type' => 'App\\Models\\TenantInvitation',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'details',
               'type' => 'array',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/CreateTenant.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Actions\\Tenancy\\CreateTenant',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => '__construct',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => NULL,
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'setupTenantRoles',
               'type' => 'App\\Actions\\Tenancy\\SetupTenantRoles',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 2,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'handle',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Create a tenant with its standard roles and an owner user.
     *
     * @param  array{name: string, email: string, password: string}  $owner
     */',
             'namespace' => 'App\\Actions\\Tenancy',
             'uses' => 
            array (
              'tenantrole' => 'App\\Enums\\TenantRole',
              'tenant' => 'App\\Models\\Tenant',
              'user' => 'App\\Models\\User',
              'warehouse' => 'App\\Models\\Warehouse',
              'tenantcontext' => 'App\\Support\\Tenancy\\TenantContext',
              'db' => 'Illuminate\\Support\\Facades\\DB',
              'hash' => 'Illuminate\\Support\\Facades\\Hash',
              'str' => 'Illuminate\\Support\\Str',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'App\\Models\\User',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'tenantName',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'owner',
               'type' => 'array',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'uniqueSlug',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'name',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/InviteMember.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Actions\\Tenancy\\InviteMember',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => '__construct',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => NULL,
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'meters',
               'type' => 'App\\Services\\Billing\\UsageMeterService',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 2,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'handle',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @throws PlanLimitExceededException
     */',
             'namespace' => 'App\\Actions\\Tenancy',
             'uses' => 
            array (
              'tenantinvitationmail' => 'App\\Mail\\TenantInvitationMail',
              'tenantinvitation' => 'App\\Models\\TenantInvitation',
              'user' => 'App\\Models\\User',
              'planlimitexceededexception' => 'App\\Services\\Billing\\PlanLimitExceededException',
              'usagemeterservice' => 'App\\Services\\Billing\\UsageMeterService',
              'mail' => 'Illuminate\\Support\\Facades\\Mail',
              'str' => 'Illuminate\\Support\\Str',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'App\\Models\\TenantInvitation',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'inviter',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'email',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            2 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'role',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Tenancy/SetupTenantRoles.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Actions\\Tenancy\\SetupTenantRoles',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedClassConstantsNode::__set_state(array(
           'constants' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedClassConstantNode::__set_state(array(
               'name' => 'PERMISSIONS',
               'value' => '[\'members.manage\' => [\'owner\', \'admin\'], \'billing.manage\' => [\'owner\'], \'products.manage\' => [\'owner\', \'admin\'], \'inventory.manage\' => [\'owner\', \'admin\', \'staff\'], \'purchase_orders.manage\' => [\'owner\', \'admin\'], \'customers.manage\' => [\'owner\', \'admin\', \'staff\'], \'customers.merge\' => [\'owner\', \'admin\'], \'orders.manage\' => [\'owner\', \'admin\', \'staff\'], \'orders.approve\' => [\'owner\', \'admin\'], \'orders.assign\' => [\'owner\', \'admin\']]',
               'attributes' => 
              array (
              ),
            )),
          ),
           'public' => true,
           'private' => false,
           'final' => false,
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Permission => roles that hold it. Extend as milestones add abilities.
     *
     * @var array<string, array<int, string>>
     */',
             'namespace' => 'App\\Actions\\Tenancy',
             'uses' => 
            array (
              'tenantrole' => 'App\\Enums\\TenantRole',
              'tenant' => 'App\\Models\\Tenant',
              'tenantcontext' => 'App\\Support\\Tenancy\\TenantContext',
              'permission' => 'Spatie\\Permission\\Models\\Permission',
              'role' => 'Spatie\\Permission\\Models\\Role',
              'permissionregistrar' => 'Spatie\\Permission\\PermissionRegistrar',
            ),
             'constUses' => 
            array (
            ),
          )),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'handle',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Create (or sync) the standard roles and permissions for a tenant.
     */',
             'namespace' => 'App\\Actions\\Tenancy',
             'uses' => 
            array (
              'tenantrole' => 'App\\Enums\\TenantRole',
              'tenant' => 'App\\Models\\Tenant',
              'tenantcontext' => 'App\\Support\\Tenancy\\TenantContext',
              'permission' => 'Spatie\\Permission\\Models\\Permission',
              'role' => 'Spatie\\Permission\\Models\\Role',
              'permissionregistrar' => 'Spatie\\Permission\\PermissionRegistrar',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'tenant',
               'type' => 'App\\Models\\Tenant',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Enums/InvoiceStatus.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedEnumNode::__set_state(array(
       'name' => 'App\\Enums\\InvoiceStatus',
       'scalarType' => 'string',
       'phpDoc' => NULL,
       'implements' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Pending',
           'value' => '\'pending\'',
           'phpDoc' => NULL,
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Paid',
           'value' => '\'paid\'',
           'phpDoc' => NULL,
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Failed',
           'value' => '\'failed\'',
           'phpDoc' => NULL,
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Cancelled',
           'value' => '\'cancelled\'',
           'phpDoc' => NULL,
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Enums/OrderChannel.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedEnumNode::__set_state(array(
       'name' => 'App\\Enums\\OrderChannel',
       'scalarType' => 'string',
       'phpDoc' => NULL,
       'implements' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Manual',
           'value' => '\'manual\'',
           'phpDoc' => NULL,
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'WooCommerce',
           'value' => '\'woocommerce\'',
           'phpDoc' => NULL,
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Shopify',
           'value' => '\'shopify\'',
           'phpDoc' => NULL,
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Api',
           'value' => '\'api\'',
           'phpDoc' => NULL,
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Enums/OrderStatus.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedEnumNode::__set_state(array(
       'name' => 'App\\Enums\\OrderStatus',
       'scalarType' => 'string',
       'phpDoc' => NULL,
       'implements' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Pending',
           'value' => '\'pending\'',
           'phpDoc' => NULL,
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Approved',
           'value' => '\'approved\'',
           'phpDoc' => NULL,
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Packed',
           'value' => '\'packed\'',
           'phpDoc' => NULL,
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Shipped',
           'value' => '\'shipped\'',
           'phpDoc' => NULL,
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Delivered',
           'value' => '\'delivered\'',
           'phpDoc' => NULL,
        )),
        5 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Returned',
           'value' => '\'returned\'',
           'phpDoc' => NULL,
        )),
        6 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Cancelled',
           'value' => '\'cancelled\'',
           'phpDoc' => NULL,
        )),
        7 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'allowedTransitions',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<int, self>
     */',
             'namespace' => 'App\\Enums',
             'uses' => 
            array (
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        8 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'canTransitionTo',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'target',
               'type' => 'self',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        9 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'stockIsCommitted',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Statuses in which stock has been taken out of inventory.
     */',
             'namespace' => 'App\\Enums',
             'uses' => 
            array (
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        10 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'isTerminal',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Enums/PaymentMethod.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedEnumNode::__set_state(array(
       'name' => 'App\\Enums\\PaymentMethod',
       'scalarType' => 'string',
       'phpDoc' => NULL,
       'implements' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Cod',
           'value' => '\'cod\'',
           'phpDoc' => NULL,
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Prepaid',
           'value' => '\'prepaid\'',
           'phpDoc' => NULL,
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Enums/PaymentStatus.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedEnumNode::__set_state(array(
       'name' => 'App\\Enums\\PaymentStatus',
       'scalarType' => 'string',
       'phpDoc' => NULL,
       'implements' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Initiated',
           'value' => '\'initiated\'',
           'phpDoc' => NULL,
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Completed',
           'value' => '\'completed\'',
           'phpDoc' => NULL,
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Failed',
           'value' => '\'failed\'',
           'phpDoc' => NULL,
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Refunded',
           'value' => '\'refunded\'',
           'phpDoc' => NULL,
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Enums/PurchaseOrderStatus.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedEnumNode::__set_state(array(
       'name' => 'App\\Enums\\PurchaseOrderStatus',
       'scalarType' => 'string',
       'phpDoc' => NULL,
       'implements' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Ordered',
           'value' => '\'ordered\'',
           'phpDoc' => NULL,
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Received',
           'value' => '\'received\'',
           'phpDoc' => NULL,
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Cancelled',
           'value' => '\'cancelled\'',
           'phpDoc' => NULL,
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Enums/StockMovementType.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedEnumNode::__set_state(array(
       'name' => 'App\\Enums\\StockMovementType',
       'scalarType' => 'string',
       'phpDoc' => NULL,
       'implements' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Purchase',
           'value' => '\'purchase\'',
           'phpDoc' => NULL,
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Sale',
           'value' => '\'sale\'',
           'phpDoc' => NULL,
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'TransferIn',
           'value' => '\'transfer_in\'',
           'phpDoc' => NULL,
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'TransferOut',
           'value' => '\'transfer_out\'',
           'phpDoc' => NULL,
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Adjustment',
           'value' => '\'adjustment\'',
           'phpDoc' => NULL,
        )),
        5 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Return',
           'value' => '\'return\'',
           'phpDoc' => NULL,
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Enums/SubscriptionStatus.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedEnumNode::__set_state(array(
       'name' => 'App\\Enums\\SubscriptionStatus',
       'scalarType' => 'string',
       'phpDoc' => NULL,
       'implements' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Trialing',
           'value' => '\'trialing\'',
           'phpDoc' => NULL,
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Active',
           'value' => '\'active\'',
           'phpDoc' => NULL,
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Cancelled',
           'value' => '\'cancelled\'',
           'phpDoc' => NULL,
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Expired',
           'value' => '\'expired\'',
           'phpDoc' => NULL,
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Enums/TenantRole.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedEnumNode::__set_state(array(
       'name' => 'App\\Enums\\TenantRole',
       'scalarType' => 'string',
       'phpDoc' => NULL,
       'implements' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Owner',
           'value' => '\'owner\'',
           'phpDoc' => NULL,
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Admin',
           'value' => '\'admin\'',
           'phpDoc' => NULL,
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedEnumCaseNode::__set_state(array(
           'name' => 'Staff',
           'value' => '\'staff\'',
           'phpDoc' => NULL,
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'values',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<int, string>
     */',
             'namespace' => 'App\\Enums',
             'uses' => 
            array (
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'invitable',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Roles that can be granted through an invitation.
     *
     * @return array<int, string>
     */',
             'namespace' => 'App\\Enums',
             'uses' => 
            array (
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/AuthenticatedSessionController.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Controllers\\Auth\\AuthenticatedSessionController',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'App\\Http\\Controllers\\Controller',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'create',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Display the login view.
     */',
             'namespace' => 'App\\Http\\Controllers\\Auth',
             'uses' => 
            array (
              'controller' => 'App\\Http\\Controllers\\Controller',
              'loginrequest' => 'App\\Http\\Requests\\Auth\\LoginRequest',
              'redirectresponse' => 'Illuminate\\Http\\RedirectResponse',
              'request' => 'Illuminate\\Http\\Request',
              'auth' => 'Illuminate\\Support\\Facades\\Auth',
              'view' => 'Illuminate\\View\\View',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\View\\View',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'store',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Handle an incoming authentication request.
     */',
             'namespace' => 'App\\Http\\Controllers\\Auth',
             'uses' => 
            array (
              'controller' => 'App\\Http\\Controllers\\Controller',
              'loginrequest' => 'App\\Http\\Requests\\Auth\\LoginRequest',
              'redirectresponse' => 'Illuminate\\Http\\RedirectResponse',
              'request' => 'Illuminate\\Http\\Request',
              'auth' => 'Illuminate\\Support\\Facades\\Auth',
              'view' => 'Illuminate\\View\\View',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'App\\Http\\Requests\\Auth\\LoginRequest',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'destroy',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Destroy an authenticated session.
     */',
             'namespace' => 'App\\Http\\Controllers\\Auth',
             'uses' => 
            array (
              'controller' => 'App\\Http\\Controllers\\Controller',
              'loginrequest' => 'App\\Http\\Requests\\Auth\\LoginRequest',
              'redirectresponse' => 'Illuminate\\Http\\RedirectResponse',
              'request' => 'Illuminate\\Http\\Request',
              'auth' => 'Illuminate\\Support\\Facades\\Auth',
              'view' => 'Illuminate\\View\\View',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/ConfirmablePasswordController.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Controllers\\Auth\\ConfirmablePasswordController',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'App\\Http\\Controllers\\Controller',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'show',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Show the confirm password view.
     */',
             'namespace' => 'App\\Http\\Controllers\\Auth',
             'uses' => 
            array (
              'controller' => 'App\\Http\\Controllers\\Controller',
              'redirectresponse' => 'Illuminate\\Http\\RedirectResponse',
              'request' => 'Illuminate\\Http\\Request',
              'auth' => 'Illuminate\\Support\\Facades\\Auth',
              'validationexception' => 'Illuminate\\Validation\\ValidationException',
              'view' => 'Illuminate\\View\\View',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\View\\View',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'store',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Confirm the user\'s password.
     */',
             'namespace' => 'App\\Http\\Controllers\\Auth',
             'uses' => 
            array (
              'controller' => 'App\\Http\\Controllers\\Controller',
              'redirectresponse' => 'Illuminate\\Http\\RedirectResponse',
              'request' => 'Illuminate\\Http\\Request',
              'auth' => 'Illuminate\\Support\\Facades\\Auth',
              'validationexception' => 'Illuminate\\Validation\\ValidationException',
              'view' => 'Illuminate\\View\\View',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/NewPasswordController.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Controllers\\Auth\\NewPasswordController',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'App\\Http\\Controllers\\Controller',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'create',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Display the password reset view.
     */',
             'namespace' => 'App\\Http\\Controllers\\Auth',
             'uses' => 
            array (
              'controller' => 'App\\Http\\Controllers\\Controller',
              'user' => 'App\\Models\\User',
              'passwordreset' => 'Illuminate\\Auth\\Events\\PasswordReset',
              'redirectresponse' => 'Illuminate\\Http\\RedirectResponse',
              'request' => 'Illuminate\\Http\\Request',
              'hash' => 'Illuminate\\Support\\Facades\\Hash',
              'password' => 'Illuminate\\Support\\Facades\\Password',
              'str' => 'Illuminate\\Support\\Str',
              'rules' => 'Illuminate\\Validation\\Rules',
              'validationexception' => 'Illuminate\\Validation\\ValidationException',
              'view' => 'Illuminate\\View\\View',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\View\\View',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'store',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Handle an incoming new password request.
     *
     * @throws ValidationException
     */',
             'namespace' => 'App\\Http\\Controllers\\Auth',
             'uses' => 
            array (
              'controller' => 'App\\Http\\Controllers\\Controller',
              'user' => 'App\\Models\\User',
              'passwordreset' => 'Illuminate\\Auth\\Events\\PasswordReset',
              'redirectresponse' => 'Illuminate\\Http\\RedirectResponse',
              'request' => 'Illuminate\\Http\\Request',
              'hash' => 'Illuminate\\Support\\Facades\\Hash',
              'password' => 'Illuminate\\Support\\Facades\\Password',
              'str' => 'Illuminate\\Support\\Str',
              'rules' => 'Illuminate\\Validation\\Rules',
              'validationexception' => 'Illuminate\\Validation\\ValidationException',
              'view' => 'Illuminate\\View\\View',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/PasswordController.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Controllers\\Auth\\PasswordController',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'App\\Http\\Controllers\\Controller',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'update',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Update the user\'s password.
     */',
             'namespace' => 'App\\Http\\Controllers\\Auth',
             'uses' => 
            array (
              'controller' => 'App\\Http\\Controllers\\Controller',
              'redirectresponse' => 'Illuminate\\Http\\RedirectResponse',
              'request' => 'Illuminate\\Http\\Request',
              'hash' => 'Illuminate\\Support\\Facades\\Hash',
              'password' => 'Illuminate\\Validation\\Rules\\Password',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/PasswordResetLinkController.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Controllers\\Auth\\PasswordResetLinkController',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'App\\Http\\Controllers\\Controller',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'create',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Display the password reset link request view.
     */',
             'namespace' => 'App\\Http\\Controllers\\Auth',
             'uses' => 
            array (
              'controller' => 'App\\Http\\Controllers\\Controller',
              'redirectresponse' => 'Illuminate\\Http\\RedirectResponse',
              'request' => 'Illuminate\\Http\\Request',
              'password' => 'Illuminate\\Support\\Facades\\Password',
              'validationexception' => 'Illuminate\\Validation\\ValidationException',
              'view' => 'Illuminate\\View\\View',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\View\\View',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'store',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Handle an incoming password reset link request.
     *
     * @throws ValidationException
     */',
             'namespace' => 'App\\Http\\Controllers\\Auth',
             'uses' => 
            array (
              'controller' => 'App\\Http\\Controllers\\Controller',
              'redirectresponse' => 'Illuminate\\Http\\RedirectResponse',
              'request' => 'Illuminate\\Http\\Request',
              'password' => 'Illuminate\\Support\\Facades\\Password',
              'validationexception' => 'Illuminate\\Validation\\ValidationException',
              'view' => 'Illuminate\\View\\View',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Auth/RegisteredUserController.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Controllers\\Auth\\RegisteredUserController',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'App\\Http\\Controllers\\Controller',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'create',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Display the registration view.
     */',
             'namespace' => 'App\\Http\\Controllers\\Auth',
             'uses' => 
            array (
              'starttrial' => 'App\\Actions\\Billing\\StartTrial',
              'createtenant' => 'App\\Actions\\Tenancy\\CreateTenant',
              'controller' => 'App\\Http\\Controllers\\Controller',
              'registerrequest' => 'App\\Http\\Requests\\Auth\\RegisterRequest',
              'registered' => 'Illuminate\\Auth\\Events\\Registered',
              'redirectresponse' => 'Illuminate\\Http\\RedirectResponse',
              'auth' => 'Illuminate\\Support\\Facades\\Auth',
              'view' => 'Illuminate\\View\\View',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\View\\View',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'store',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Handle an incoming registration request: creates the tenant and its owner.
     */',
             'namespace' => 'App\\Http\\Controllers\\Auth',
             'uses' => 
            array (
              'starttrial' => 'App\\Actions\\Billing\\StartTrial',
              'createtenant' => 'App\\Actions\\Tenancy\\CreateTenant',
              'controller' => 'App\\Http\\Controllers\\Controller',
              'registerrequest' => 'App\\Http\\Requests\\Auth\\RegisterRequest',
              'registered' => 'Illuminate\\Auth\\Events\\Registered',
              'redirectresponse' => 'Illuminate\\Http\\RedirectResponse',
              'auth' => 'Illuminate\\Support\\Facades\\Auth',
              'view' => 'Illuminate\\View\\View',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'App\\Http\\Requests\\Auth\\RegisterRequest',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'createTenant',
               'type' => 'App\\Actions\\Tenancy\\CreateTenant',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            2 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'startTrial',
               'type' => 'App\\Actions\\Billing\\StartTrial',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/BillingController.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Controllers\\Billing\\BillingController',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'App\\Http\\Controllers\\Controller',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'index',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\View\\View',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'context',
               'type' => 'App\\Support\\Tenancy\\TenantContext',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'meters',
               'type' => 'App\\Services\\Billing\\UsageMeterService',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            2 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'payments',
               'type' => 'App\\Services\\Payments\\PaymentManager',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/BkashCallbackController.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Controllers\\Billing\\BkashCallbackController',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'App\\Http\\Controllers\\Controller',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => '__invoke',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'payments',
               'type' => 'App\\Services\\Payments\\PaymentManager',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            2 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'completePayment',
               'type' => 'App\\Actions\\Billing\\CompleteInvoicePayment',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/CheckoutController.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Controllers\\Billing\\CheckoutController',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'App\\Http\\Controllers\\Controller',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'store',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'App\\Http\\Requests\\Billing\\StartCheckoutRequest',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'startCheckout',
               'type' => 'App\\Actions\\Billing\\StartCheckout',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Billing/SslcommerzCallbackController.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Controllers\\Billing\\SslcommerzCallbackController',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'App\\Http\\Controllers\\Controller',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => '__construct',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => NULL,
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'payments',
               'type' => 'App\\Services\\Payments\\PaymentManager',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 2,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'completePayment',
               'type' => 'App\\Actions\\Billing\\CompleteInvoicePayment',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 2,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'handle',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Browser redirect target for success/fail/cancel outcomes.
     */',
             'namespace' => 'App\\Http\\Controllers\\Billing',
             'uses' => 
            array (
              'completeinvoicepayment' => 'App\\Actions\\Billing\\CompleteInvoicePayment',
              'invoicestatus' => 'App\\Enums\\InvoiceStatus',
              'paymentstatus' => 'App\\Enums\\PaymentStatus',
              'controller' => 'App\\Http\\Controllers\\Controller',
              'payment' => 'App\\Models\\Payment',
              'subscriptioninvoice' => 'App\\Models\\SubscriptionInvoice',
              'paymentmanager' => 'App\\Services\\Payments\\PaymentManager',
              'redirectresponse' => 'Illuminate\\Http\\RedirectResponse',
              'request' => 'Illuminate\\Http\\Request',
              'response' => 'Illuminate\\Http\\Response',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'outcome',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'ipn',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Server-to-server IPN: validate and settle idempotently.
     */',
             'namespace' => 'App\\Http\\Controllers\\Billing',
             'uses' => 
            array (
              'completeinvoicepayment' => 'App\\Actions\\Billing\\CompleteInvoicePayment',
              'invoicestatus' => 'App\\Enums\\InvoiceStatus',
              'paymentstatus' => 'App\\Enums\\PaymentStatus',
              'controller' => 'App\\Http\\Controllers\\Controller',
              'payment' => 'App\\Models\\Payment',
              'subscriptioninvoice' => 'App\\Models\\SubscriptionInvoice',
              'paymentmanager' => 'App\\Services\\Payments\\PaymentManager',
              'redirectresponse' => 'Illuminate\\Http\\RedirectResponse',
              'request' => 'Illuminate\\Http\\Request',
              'response' => 'Illuminate\\Http\\Response',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\Response',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'markAbandoned',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'tranId',
               'type' => 'mixed',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'outcome',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Controller.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Controllers\\Controller',
       'phpDoc' => NULL,
       'abstract' => true,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Customers/CustomerController.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Controllers\\Customers\\CustomerController',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'App\\Http\\Controllers\\Controller',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'index',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\View\\View',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'create',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\View\\View',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'store',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'App\\Http\\Requests\\Customers\\StoreCustomerRequest',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'findOrCreate',
               'type' => 'App\\Actions\\Customers\\FindOrCreateCustomer',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'show',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\View\\View',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'customer',
               'type' => 'App\\Models\\Customer',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'edit',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\View\\View',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'customer',
               'type' => 'App\\Models\\Customer',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        5 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'update',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'App\\Http\\Requests\\Customers\\UpdateCustomerRequest',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'customer',
               'type' => 'App\\Models\\Customer',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Customers/MergeCustomerController.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Controllers\\Customers\\MergeCustomerController',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'App\\Http\\Controllers\\Controller',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => '__invoke',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'customer',
               'type' => 'App\\Models\\Customer',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            2 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'mergeCustomers',
               'type' => 'App\\Actions\\Customers\\MergeCustomers',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/InventoryController.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Controllers\\Inventory\\InventoryController',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'App\\Http\\Controllers\\Controller',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'index',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\View\\View',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'adjust',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'App\\Http\\Requests\\Inventory\\AdjustStockRequest',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'adjustStock',
               'type' => 'App\\Actions\\Inventory\\AdjustStock',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'transfer',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'App\\Http\\Requests\\Inventory\\TransferStockRequest',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'transferStock',
               'type' => 'App\\Actions\\Inventory\\TransferStock',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/PurchaseOrderController.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Controllers\\Inventory\\PurchaseOrderController',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'App\\Http\\Controllers\\Controller',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'index',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\View\\View',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'create',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\View\\View',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'store',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'App\\Http\\Requests\\Inventory\\StorePurchaseOrderRequest',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'createPurchaseOrder',
               'type' => 'App\\Actions\\Inventory\\CreatePurchaseOrder',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'show',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\View\\View',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'purchaseOrder',
               'type' => 'App\\Models\\PurchaseOrder',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'receive',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'purchaseOrder',
               'type' => 'App\\Models\\PurchaseOrder',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            2 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'receivePurchaseOrder',
               'type' => 'App\\Actions\\Inventory\\ReceivePurchaseOrder',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        5 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'cancel',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'purchaseOrder',
               'type' => 'App\\Models\\PurchaseOrder',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Inventory/WarehouseController.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Controllers\\Inventory\\WarehouseController',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'App\\Http\\Controllers\\Controller',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'index',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\View\\View',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'store',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'App\\Http\\Requests\\Inventory\\StoreWarehouseRequest',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Members/AcceptInvitationController.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Controllers\\Members\\AcceptInvitationController',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'App\\Http\\Controllers\\Controller',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'show',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\View\\View',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'token',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'store',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'App\\Http\\Requests\\Members\\AcceptInvitationRequest',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'token',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            2 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'acceptInvitation',
               'type' => 'App\\Actions\\Tenancy\\AcceptInvitation',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'pendingInvitation',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'App\\Models\\TenantInvitation',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'token',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Members/InvitationController.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Controllers\\Members\\InvitationController',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'App\\Http\\Controllers\\Controller',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'store',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'App\\Http\\Requests\\Members\\StoreInvitationRequest',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'inviteMember',
               'type' => 'App\\Actions\\Tenancy\\InviteMember',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'destroy',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'invitation',
               'type' => 'App\\Models\\TenantInvitation',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Members/MemberController.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Controllers\\Members\\MemberController',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'App\\Http\\Controllers\\Controller',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'index',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\View\\View',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'deactivate',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'member',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'activate',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'member',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Orders/OrderController.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Controllers\\Orders\\OrderController',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'App\\Http\\Controllers\\Controller',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'index',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\View\\View',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'create',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\View\\View',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'store',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'App\\Http\\Requests\\Orders\\StoreOrderRequest',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'createOrder',
               'type' => 'App\\Actions\\Orders\\CreateOrder',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'show',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\View\\View',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'order',
               'type' => 'App\\Models\\Order',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'transition',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'App\\Http\\Requests\\Orders\\TransitionOrderRequest',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'order',
               'type' => 'App\\Models\\Order',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            2 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'transition',
               'type' => 'App\\Actions\\Orders\\TransitionOrderStatus',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        5 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'assign',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'order',
               'type' => 'App\\Models\\Order',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Orders/OrderDocumentController.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Controllers\\Orders\\OrderDocumentController',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'App\\Http\\Controllers\\Controller',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'invoice',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\Response',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'order',
               'type' => 'App\\Models\\Order',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'packingSlip',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\Response',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'order',
               'type' => 'App\\Models\\Order',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Products/CategoryController.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Controllers\\Products\\CategoryController',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'App\\Http\\Controllers\\Controller',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'store',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/Products/ProductController.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Controllers\\Products\\ProductController',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'App\\Http\\Controllers\\Controller',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'index',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\View\\View',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'create',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\View\\View',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'store',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'App\\Http\\Requests\\Products\\StoreProductRequest',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'createProduct',
               'type' => 'App\\Actions\\Products\\CreateProduct',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'edit',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\View\\View',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'product',
               'type' => 'App\\Models\\Product',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'update',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'App\\Http\\Requests\\Products\\UpdateProductRequest',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'product',
               'type' => 'App\\Models\\Product',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            2 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'updateProduct',
               'type' => 'App\\Actions\\Products\\UpdateProduct',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Controllers/ProfileController.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Controllers\\ProfileController',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'App\\Http\\Controllers\\Controller',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'edit',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Display the user\'s profile form.
     */',
             'namespace' => 'App\\Http\\Controllers',
             'uses' => 
            array (
              'profileupdaterequest' => 'App\\Http\\Requests\\ProfileUpdateRequest',
              'redirectresponse' => 'Illuminate\\Http\\RedirectResponse',
              'request' => 'Illuminate\\Http\\Request',
              'auth' => 'Illuminate\\Support\\Facades\\Auth',
              'redirect' => 'Illuminate\\Support\\Facades\\Redirect',
              'view' => 'Illuminate\\View\\View',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\View\\View',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'update',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Update the user\'s profile information.
     */',
             'namespace' => 'App\\Http\\Controllers',
             'uses' => 
            array (
              'profileupdaterequest' => 'App\\Http\\Requests\\ProfileUpdateRequest',
              'redirectresponse' => 'Illuminate\\Http\\RedirectResponse',
              'request' => 'Illuminate\\Http\\Request',
              'auth' => 'Illuminate\\Support\\Facades\\Auth',
              'redirect' => 'Illuminate\\Support\\Facades\\Redirect',
              'view' => 'Illuminate\\View\\View',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'App\\Http\\Requests\\ProfileUpdateRequest',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'destroy',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Delete the user\'s account.
     */',
             'namespace' => 'App\\Http\\Controllers',
             'uses' => 
            array (
              'profileupdaterequest' => 'App\\Http\\Requests\\ProfileUpdateRequest',
              'redirectresponse' => 'Illuminate\\Http\\RedirectResponse',
              'request' => 'Illuminate\\Http\\Request',
              'auth' => 'Illuminate\\Support\\Facades\\Auth',
              'redirect' => 'Illuminate\\Support\\Facades\\Redirect',
              'view' => 'Illuminate\\View\\View',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Middleware/EnsureUserIsActive.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Middleware\\EnsureUserIsActive',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'handle',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Symfony\\Component\\HttpFoundation\\Response',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'next',
               'type' => 'Closure',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Middleware/SetCurrentTenant.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Middleware\\SetCurrentTenant',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => '__construct',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => NULL,
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'context',
               'type' => 'App\\Support\\Tenancy\\TenantContext',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 2,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'handle',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Symfony\\Component\\HttpFoundation\\Response',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'next',
               'type' => 'Closure',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Auth/LoginRequest.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Requests\\Auth\\LoginRequest',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Foundation\\Http\\FormRequest',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'authorize',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Determine if the user is authorized to make this request.
     */',
             'namespace' => 'App\\Http\\Requests\\Auth',
             'uses' => 
            array (
              'lockout' => 'Illuminate\\Auth\\Events\\Lockout',
              'validationrule' => 'Illuminate\\Contracts\\Validation\\ValidationRule',
              'formrequest' => 'Illuminate\\Foundation\\Http\\FormRequest',
              'auth' => 'Illuminate\\Support\\Facades\\Auth',
              'ratelimiter' => 'Illuminate\\Support\\Facades\\RateLimiter',
              'str' => 'Illuminate\\Support\\Str',
              'validationexception' => 'Illuminate\\Validation\\ValidationException',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'rules',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */',
             'namespace' => 'App\\Http\\Requests\\Auth',
             'uses' => 
            array (
              'lockout' => 'Illuminate\\Auth\\Events\\Lockout',
              'validationrule' => 'Illuminate\\Contracts\\Validation\\ValidationRule',
              'formrequest' => 'Illuminate\\Foundation\\Http\\FormRequest',
              'auth' => 'Illuminate\\Support\\Facades\\Auth',
              'ratelimiter' => 'Illuminate\\Support\\Facades\\RateLimiter',
              'str' => 'Illuminate\\Support\\Str',
              'validationexception' => 'Illuminate\\Validation\\ValidationException',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'authenticate',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Attempt to authenticate the request\'s credentials.
     *
     * @throws ValidationException
     */',
             'namespace' => 'App\\Http\\Requests\\Auth',
             'uses' => 
            array (
              'lockout' => 'Illuminate\\Auth\\Events\\Lockout',
              'validationrule' => 'Illuminate\\Contracts\\Validation\\ValidationRule',
              'formrequest' => 'Illuminate\\Foundation\\Http\\FormRequest',
              'auth' => 'Illuminate\\Support\\Facades\\Auth',
              'ratelimiter' => 'Illuminate\\Support\\Facades\\RateLimiter',
              'str' => 'Illuminate\\Support\\Str',
              'validationexception' => 'Illuminate\\Validation\\ValidationException',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'ensureIsNotRateLimited',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */',
             'namespace' => 'App\\Http\\Requests\\Auth',
             'uses' => 
            array (
              'lockout' => 'Illuminate\\Auth\\Events\\Lockout',
              'validationrule' => 'Illuminate\\Contracts\\Validation\\ValidationRule',
              'formrequest' => 'Illuminate\\Foundation\\Http\\FormRequest',
              'auth' => 'Illuminate\\Support\\Facades\\Auth',
              'ratelimiter' => 'Illuminate\\Support\\Facades\\RateLimiter',
              'str' => 'Illuminate\\Support\\Str',
              'validationexception' => 'Illuminate\\Validation\\ValidationException',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'throttleKey',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Get the rate limiting throttle key for the request.
     */',
             'namespace' => 'App\\Http\\Requests\\Auth',
             'uses' => 
            array (
              'lockout' => 'Illuminate\\Auth\\Events\\Lockout',
              'validationrule' => 'Illuminate\\Contracts\\Validation\\ValidationRule',
              'formrequest' => 'Illuminate\\Foundation\\Http\\FormRequest',
              'auth' => 'Illuminate\\Support\\Facades\\Auth',
              'ratelimiter' => 'Illuminate\\Support\\Facades\\RateLimiter',
              'str' => 'Illuminate\\Support\\Str',
              'validationexception' => 'Illuminate\\Validation\\ValidationException',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Auth/RegisterRequest.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Requests\\Auth\\RegisterRequest',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Foundation\\Http\\FormRequest',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'authorize',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'rules',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, array<int, mixed>>
     */',
             'namespace' => 'App\\Http\\Requests\\Auth',
             'uses' => 
            array (
              'user' => 'App\\Models\\User',
              'formrequest' => 'Illuminate\\Foundation\\Http\\FormRequest',
              'rules' => 'Illuminate\\Validation\\Rules',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Billing/StartCheckoutRequest.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Requests\\Billing\\StartCheckoutRequest',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Foundation\\Http\\FormRequest',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'authorize',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'rules',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, array<int, mixed>>
     */',
             'namespace' => 'App\\Http\\Requests\\Billing',
             'uses' => 
            array (
              'plan' => 'App\\Models\\Plan',
              'paymentmanager' => 'App\\Services\\Payments\\PaymentManager',
              'formrequest' => 'Illuminate\\Foundation\\Http\\FormRequest',
              'rule' => 'Illuminate\\Validation\\Rule',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Customers/StoreCustomerRequest.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Requests\\Customers\\StoreCustomerRequest',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Foundation\\Http\\FormRequest',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'authorize',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'prepareForValidation',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'rules',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, array<int, mixed>>
     */',
             'namespace' => 'App\\Http\\Requests\\Customers',
             'uses' => 
            array (
              'customer' => 'App\\Models\\Customer',
              'bangladeshiphone' => 'App\\Rules\\BangladeshiPhone',
              'formrequest' => 'Illuminate\\Foundation\\Http\\FormRequest',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Customers/UpdateCustomerRequest.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Requests\\Customers\\UpdateCustomerRequest',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Foundation\\Http\\FormRequest',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'authorize',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'prepareForValidation',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'rules',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, array<int, mixed>>
     */',
             'namespace' => 'App\\Http\\Requests\\Customers',
             'uses' => 
            array (
              'customer' => 'App\\Models\\Customer',
              'bangladeshiphone' => 'App\\Rules\\BangladeshiPhone',
              'formrequest' => 'Illuminate\\Foundation\\Http\\FormRequest',
              'rule' => 'Illuminate\\Validation\\Rule',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Inventory/AdjustStockRequest.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Requests\\Inventory\\AdjustStockRequest',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Foundation\\Http\\FormRequest',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'authorize',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'rules',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, array<int, mixed>>
     */',
             'namespace' => 'App\\Http\\Requests\\Inventory',
             'uses' => 
            array (
              'formrequest' => 'Illuminate\\Foundation\\Http\\FormRequest',
              'rule' => 'Illuminate\\Validation\\Rule',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Inventory/StorePurchaseOrderRequest.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Requests\\Inventory\\StorePurchaseOrderRequest',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Foundation\\Http\\FormRequest',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'authorize',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'rules',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, array<int, mixed>>
     */',
             'namespace' => 'App\\Http\\Requests\\Inventory',
             'uses' => 
            array (
              'purchaseorder' => 'App\\Models\\PurchaseOrder',
              'formrequest' => 'Illuminate\\Foundation\\Http\\FormRequest',
              'rule' => 'Illuminate\\Validation\\Rule',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Inventory/StoreWarehouseRequest.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Requests\\Inventory\\StoreWarehouseRequest',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Foundation\\Http\\FormRequest',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'authorize',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'rules',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, array<int, mixed>>
     */',
             'namespace' => 'App\\Http\\Requests\\Inventory',
             'uses' => 
            array (
              'warehouse' => 'App\\Models\\Warehouse',
              'formrequest' => 'Illuminate\\Foundation\\Http\\FormRequest',
              'rule' => 'Illuminate\\Validation\\Rule',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Inventory/TransferStockRequest.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Requests\\Inventory\\TransferStockRequest',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Foundation\\Http\\FormRequest',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'authorize',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'rules',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, array<int, mixed>>
     */',
             'namespace' => 'App\\Http\\Requests\\Inventory',
             'uses' => 
            array (
              'formrequest' => 'Illuminate\\Foundation\\Http\\FormRequest',
              'rule' => 'Illuminate\\Validation\\Rule',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Members/AcceptInvitationRequest.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Requests\\Members\\AcceptInvitationRequest',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Foundation\\Http\\FormRequest',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'authorize',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'rules',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, array<int, mixed>>
     */',
             'namespace' => 'App\\Http\\Requests\\Members',
             'uses' => 
            array (
              'formrequest' => 'Illuminate\\Foundation\\Http\\FormRequest',
              'rules' => 'Illuminate\\Validation\\Rules',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Members/StoreInvitationRequest.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Requests\\Members\\StoreInvitationRequest',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Foundation\\Http\\FormRequest',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'authorize',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'rules',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, array<int, mixed>>
     */',
             'namespace' => 'App\\Http\\Requests\\Members',
             'uses' => 
            array (
              'tenantrole' => 'App\\Enums\\TenantRole',
              'tenantinvitation' => 'App\\Models\\TenantInvitation',
              'user' => 'App\\Models\\User',
              'formrequest' => 'Illuminate\\Foundation\\Http\\FormRequest',
              'rule' => 'Illuminate\\Validation\\Rule',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'messages',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, string>
     */',
             'namespace' => 'App\\Http\\Requests\\Members',
             'uses' => 
            array (
              'tenantrole' => 'App\\Enums\\TenantRole',
              'tenantinvitation' => 'App\\Models\\TenantInvitation',
              'user' => 'App\\Models\\User',
              'formrequest' => 'Illuminate\\Foundation\\Http\\FormRequest',
              'rule' => 'Illuminate\\Validation\\Rule',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Orders/StoreOrderRequest.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Requests\\Orders\\StoreOrderRequest',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Foundation\\Http\\FormRequest',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'authorize',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'prepareForValidation',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'rules',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, array<int, mixed>>
     */',
             'namespace' => 'App\\Http\\Requests\\Orders',
             'uses' => 
            array (
              'paymentmethod' => 'App\\Enums\\PaymentMethod',
              'order' => 'App\\Models\\Order',
              'bangladeshiphone' => 'App\\Rules\\BangladeshiPhone',
              'formrequest' => 'Illuminate\\Foundation\\Http\\FormRequest',
              'rule' => 'Illuminate\\Validation\\Rule',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Orders/TransitionOrderRequest.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Requests\\Orders\\TransitionOrderRequest',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Foundation\\Http\\FormRequest',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'authorize',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'rules',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, array<int, mixed>>
     */',
             'namespace' => 'App\\Http\\Requests\\Orders',
             'uses' => 
            array (
              'orderstatus' => 'App\\Enums\\OrderStatus',
              'order' => 'App\\Models\\Order',
              'formrequest' => 'Illuminate\\Foundation\\Http\\FormRequest',
              'rule' => 'Illuminate\\Validation\\Rule',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Products/StoreProductRequest.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Requests\\Products\\StoreProductRequest',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Foundation\\Http\\FormRequest',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'authorize',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'rules',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, array<int, mixed>>
     */',
             'namespace' => 'App\\Http\\Requests\\Products',
             'uses' => 
            array (
              'product' => 'App\\Models\\Product',
              'productvariant' => 'App\\Models\\ProductVariant',
              'formrequest' => 'Illuminate\\Foundation\\Http\\FormRequest',
              'rule' => 'Illuminate\\Validation\\Rule',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/Products/UpdateProductRequest.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Requests\\Products\\UpdateProductRequest',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Foundation\\Http\\FormRequest',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'authorize',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'rules',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, array<int, mixed>>
     */',
             'namespace' => 'App\\Http\\Requests\\Products',
             'uses' => 
            array (
              'product' => 'App\\Models\\Product',
              'productvariant' => 'App\\Models\\ProductVariant',
              'formrequest' => 'Illuminate\\Foundation\\Http\\FormRequest',
              'rule' => 'Illuminate\\Validation\\Rule',
              'validator' => 'Illuminate\\Validation\\Validator',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'withValidator',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'validator',
               'type' => 'Illuminate\\Validation\\Validator',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Http/Requests/ProfileUpdateRequest.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Http\\Requests\\ProfileUpdateRequest',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Foundation\\Http\\FormRequest',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'rules',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */',
             'namespace' => 'App\\Http\\Requests',
             'uses' => 
            array (
              'user' => 'App\\Models\\User',
              'validationrule' => 'Illuminate\\Contracts\\Validation\\ValidationRule',
              'formrequest' => 'Illuminate\\Foundation\\Http\\FormRequest',
              'rule' => 'Illuminate\\Validation\\Rule',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Mail/TenantInvitationMail.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Mail\\TenantInvitationMail',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Mail\\Mailable',
       'implements' => 
      array (
        0 => 'Illuminate\\Contracts\\Queue\\ShouldQueue',
      ),
       'usedTraits' => 
      array (
        0 => 'Illuminate\\Bus\\Queueable',
        1 => 'Illuminate\\Queue\\SerializesModels',
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => '__construct',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => NULL,
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'invitation',
               'type' => 'App\\Models\\TenantInvitation',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 1,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'envelope',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Mail\\Mailables\\Envelope',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'content',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Mail\\Mailables\\Content',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Category.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Models\\Category',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Database\\Eloquent\\Model',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
        1 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'fillable',
          ),
           'phpDoc' => NULL,
           'type' => NULL,
           'public' => false,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'products',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return HasMany<Product, $this>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'categoryfactory' => 'Database\\Factories\\CategoryFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Concerns/BelongsToTenant.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedTraitNode::__set_state(array(
       'name' => 'App\\Models\\Concerns\\BelongsToTenant',
       'phpDoc' => NULL,
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'bootBelongsToTenant',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'void',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'tenant',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return BelongsTo<Tenant, $this>
     */',
             'namespace' => 'App\\Models\\Concerns',
             'uses' => 
            array (
              'tenantscope' => 'App\\Models\\Scopes\\TenantScope',
              'tenant' => 'App\\Models\\Tenant',
              'tenantcontext' => 'App\\Support\\Tenancy\\TenantContext',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Customer.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Models\\Customer',
       'phpDoc' => 
      \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
         'phpDocString' => '/**
 * @property array<int, string>|null $tags
 * @property array<string, mixed>|null $courier_area_map
 */',
         'namespace' => 'App\\Models',
         'uses' => 
        array (
          'orderstatus' => 'App\\Enums\\OrderStatus',
          'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
          'customerfactory' => 'Database\\Factories\\CustomerFactory',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
        ),
         'constUses' => 
        array (
        ),
      )),
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Database\\Eloquent\\Model',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
        1 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'fillable',
          ),
           'phpDoc' => NULL,
           'type' => NULL,
           'public' => false,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'casts',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'orderstatus' => 'App\\Enums\\OrderStatus',
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'customerfactory' => 'Database\\Factories\\CustomerFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'orders',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return HasMany<Order, $this>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'orderstatus' => 'App\\Enums\\OrderStatus',
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'customerfactory' => 'Database\\Factories\\CustomerFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'lifetimeValuePaisa',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Lifetime value: total of delivered orders, in paisa.
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'orderstatus' => 'App\\Enums\\OrderStatus',
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'customerfactory' => 'Database\\Factories\\CustomerFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'int',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'returnRate',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Returned orders as a fraction of completed (delivered + returned) orders.
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'orderstatus' => 'App\\Enums\\OrderStatus',
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'customerfactory' => 'Database\\Factories\\CustomerFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => '?float',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        5 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'fullAddress',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Order.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Models\\Order',
       'phpDoc' => 
      \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
         'phpDocString' => '/**
 * @property OrderStatus $status
 * @property OrderChannel $channel
 * @property PaymentMethod $payment_method
 * @property int $subtotal_paisa
 * @property int $delivery_charge_paisa
 * @property int $discount_paisa
 * @property int $total_paisa
 * @property int $cod_amount_paisa
 * @property Carbon|null $approved_at
 */',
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
         'constUses' => 
        array (
        ),
      )),
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Database\\Eloquent\\Model',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
        1 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
        2 => 'Spatie\\Activitylog\\Models\\Concerns\\LogsActivity',
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'fillable',
          ),
           'phpDoc' => NULL,
           'type' => NULL,
           'public' => false,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'casts',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, string>
     */',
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
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'getActivitylogOptions',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Spatie\\Activitylog\\Support\\LogOptions',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'customer',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return BelongsTo<Customer, $this>
     */',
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
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'warehouse',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return BelongsTo<Warehouse, $this>
     */',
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
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        5 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'assignee',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return BelongsTo<User, $this>
     */',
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
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        6 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'items',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return HasMany<OrderItem, $this>
     */',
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
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        7 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'shippingAddress',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/OrderItem.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Models\\OrderItem',
       'phpDoc' => 
      \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
         'phpDocString' => '/**
 * @property int $quantity
 * @property int $unit_price_paisa
 */',
         'namespace' => 'App\\Models',
         'uses' => 
        array (
          'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
          'orderitemfactory' => 'Database\\Factories\\OrderItemFactory',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
        ),
         'constUses' => 
        array (
        ),
      )),
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Database\\Eloquent\\Model',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
        1 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'fillable',
          ),
           'phpDoc' => NULL,
           'type' => NULL,
           'public' => false,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'casts',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'orderitemfactory' => 'Database\\Factories\\OrderItemFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'order',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return BelongsTo<Order, $this>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'orderitemfactory' => 'Database\\Factories\\OrderItemFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'variant',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return BelongsTo<ProductVariant, $this>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'orderitemfactory' => 'Database\\Factories\\OrderItemFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'lineTotalPaisa',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'int',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Payment.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Models\\Payment',
       'phpDoc' => 
      \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
         'phpDocString' => '/**
 * @property PaymentStatus $status
 * @property int $amount_paisa
 * @property array<string, mixed>|null $payload
 */',
         'namespace' => 'App\\Models',
         'uses' => 
        array (
          'paymentstatus' => 'App\\Enums\\PaymentStatus',
          'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
          'paymentfactory' => 'Database\\Factories\\PaymentFactory',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
        ),
         'constUses' => 
        array (
        ),
      )),
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Database\\Eloquent\\Model',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
        1 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'fillable',
          ),
           'phpDoc' => NULL,
           'type' => NULL,
           'public' => false,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'casts',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'paymentstatus' => 'App\\Enums\\PaymentStatus',
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'paymentfactory' => 'Database\\Factories\\PaymentFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'invoice',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return BelongsTo<SubscriptionInvoice, $this>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'paymentstatus' => 'App\\Enums\\PaymentStatus',
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'paymentfactory' => 'Database\\Factories\\PaymentFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Plan.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Models\\Plan',
       'phpDoc' => 
      \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
         'phpDocString' => '/**
 * @property int $monthly_price_paisa
 * @property int|null $monthly_order_limit
 * @property int|null $user_limit
 * @property int|null $monthly_po_limit
 * @property int|null $sku_limit
 */',
         'namespace' => 'App\\Models',
         'uses' => 
        array (
          'planfactory' => 'Database\\Factories\\PlanFactory',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
        ),
         'constUses' => 
        array (
        ),
      )),
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Database\\Eloquent\\Model',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'fillable',
          ),
           'phpDoc' => NULL,
           'type' => NULL,
           'public' => false,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'casts',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'planfactory' => 'Database\\Factories\\PlanFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'subscriptions',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return HasMany<Subscription, $this>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'planfactory' => 'Database\\Factories\\PlanFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'limitFor',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * The limit for a metering metric (null = unlimited).
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'planfactory' => 'Database\\Factories\\PlanFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => '?int',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'metric',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'priceInBdt',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Product.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Models\\Product',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Database\\Eloquent\\Model',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
        1 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'fillable',
          ),
           'phpDoc' => NULL,
           'type' => NULL,
           'public' => false,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'casts',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'productfactory' => 'Database\\Factories\\ProductFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
              'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'category',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return BelongsTo<Category, $this>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'productfactory' => 'Database\\Factories\\ProductFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
              'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'variants',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return HasMany<ProductVariant, $this>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'productfactory' => 'Database\\Factories\\ProductFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
              'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/ProductVariant.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Models\\ProductVariant',
       'phpDoc' => 
      \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
         'phpDocString' => '/**
 * @property int $cost_price_paisa
 * @property int $selling_price_paisa
 * @property int $low_stock_threshold
 */',
         'namespace' => 'App\\Models',
         'uses' => 
        array (
          'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
          'productvariantfactory' => 'Database\\Factories\\ProductVariantFactory',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
        ),
         'constUses' => 
        array (
        ),
      )),
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Database\\Eloquent\\Model',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
        1 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'fillable',
          ),
           'phpDoc' => NULL,
           'type' => NULL,
           'public' => false,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'casts',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'productvariantfactory' => 'Database\\Factories\\ProductVariantFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
              'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'product',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return BelongsTo<Product, $this>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'productvariantfactory' => 'Database\\Factories\\ProductVariantFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
              'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'stockLevels',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return HasMany<StockLevel, $this>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'productvariantfactory' => 'Database\\Factories\\ProductVariantFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
              'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'stockMovements',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return HasMany<StockMovement, $this>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'productvariantfactory' => 'Database\\Factories\\ProductVariantFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
              'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        5 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'totalStock',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'int',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        6 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'displayName',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/PurchaseOrder.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Models\\PurchaseOrder',
       'phpDoc' => 
      \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
         'phpDocString' => '/**
 * @property PurchaseOrderStatus $status
 * @property Carbon|null $received_at
 */',
         'namespace' => 'App\\Models',
         'uses' => 
        array (
          'purchaseorderstatus' => 'App\\Enums\\PurchaseOrderStatus',
          'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
          'purchaseorderfactory' => 'Database\\Factories\\PurchaseOrderFactory',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
          'carbon' => 'Illuminate\\Support\\Carbon',
        ),
         'constUses' => 
        array (
        ),
      )),
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Database\\Eloquent\\Model',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
        1 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'fillable',
          ),
           'phpDoc' => NULL,
           'type' => NULL,
           'public' => false,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'casts',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'purchaseorderstatus' => 'App\\Enums\\PurchaseOrderStatus',
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'purchaseorderfactory' => 'Database\\Factories\\PurchaseOrderFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
              'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
              'carbon' => 'Illuminate\\Support\\Carbon',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'warehouse',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return BelongsTo<Warehouse, $this>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'purchaseorderstatus' => 'App\\Enums\\PurchaseOrderStatus',
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'purchaseorderfactory' => 'Database\\Factories\\PurchaseOrderFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
              'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
              'carbon' => 'Illuminate\\Support\\Carbon',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'items',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return HasMany<PurchaseOrderItem, $this>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'purchaseorderstatus' => 'App\\Enums\\PurchaseOrderStatus',
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'purchaseorderfactory' => 'Database\\Factories\\PurchaseOrderFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
              'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
              'carbon' => 'Illuminate\\Support\\Carbon',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'totalPaisa',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'int',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/PurchaseOrderItem.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Models\\PurchaseOrderItem',
       'phpDoc' => 
      \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
         'phpDocString' => '/**
 * @property int $quantity
 * @property int $unit_cost_paisa
 */',
         'namespace' => 'App\\Models',
         'uses' => 
        array (
          'purchaseorderitemfactory' => 'Database\\Factories\\PurchaseOrderItemFactory',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
        ),
         'constUses' => 
        array (
        ),
      )),
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Database\\Eloquent\\Model',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'fillable',
          ),
           'phpDoc' => NULL,
           'type' => NULL,
           'public' => false,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'casts',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'purchaseorderitemfactory' => 'Database\\Factories\\PurchaseOrderItemFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'purchaseOrder',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return BelongsTo<PurchaseOrder, $this>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'purchaseorderitemfactory' => 'Database\\Factories\\PurchaseOrderItemFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'variant',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return BelongsTo<ProductVariant, $this>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'purchaseorderitemfactory' => 'Database\\Factories\\PurchaseOrderItemFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Scopes/TenantScope.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Models\\Scopes\\TenantScope',
       'phpDoc' => 
      \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
         'phpDocString' => '/**
 * @template TModel of Model
 *
 * @implements Scope<TModel>
 */',
         'namespace' => 'App\\Models\\Scopes',
         'uses' => 
        array (
          'tenantcontext' => 'App\\Support\\Tenancy\\TenantContext',
          'builder' => 'Illuminate\\Database\\Eloquent\\Builder',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'scope' => 'Illuminate\\Database\\Eloquent\\Scope',
        ),
         'constUses' => 
        array (
        ),
      )),
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Scope',
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'apply',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @param  Builder<covariant TModel>  $builder
     * @param  TModel  $model
     */',
             'namespace' => 'App\\Models\\Scopes',
             'uses' => 
            array (
              'tenantcontext' => 'App\\Support\\Tenancy\\TenantContext',
              'builder' => 'Illuminate\\Database\\Eloquent\\Builder',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'scope' => 'Illuminate\\Database\\Eloquent\\Scope',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'builder',
               'type' => 'Illuminate\\Database\\Eloquent\\Builder',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'model',
               'type' => 'Illuminate\\Database\\Eloquent\\Model',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/StockLevel.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Models\\StockLevel',
       'phpDoc' => 
      \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
         'phpDocString' => '/**
 * @property int $quantity
 */',
         'namespace' => 'App\\Models',
         'uses' => 
        array (
          'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
          'stocklevelfactory' => 'Database\\Factories\\StockLevelFactory',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
        ),
         'constUses' => 
        array (
        ),
      )),
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Database\\Eloquent\\Model',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
        1 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'fillable',
          ),
           'phpDoc' => NULL,
           'type' => NULL,
           'public' => false,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'casts',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'stocklevelfactory' => 'Database\\Factories\\StockLevelFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'warehouse',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return BelongsTo<Warehouse, $this>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'stocklevelfactory' => 'Database\\Factories\\StockLevelFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'variant',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return BelongsTo<ProductVariant, $this>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'stocklevelfactory' => 'Database\\Factories\\StockLevelFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/StockMovement.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Models\\StockMovement',
       'phpDoc' => 
      \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
         'phpDocString' => '/**
 * Append-only stock ledger row.
 *
 * @property StockMovementType $type
 * @property int $quantity
 */',
         'namespace' => 'App\\Models',
         'uses' => 
        array (
          'stockmovementtype' => 'App\\Enums\\StockMovementType',
          'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
          'stockmovementfactory' => 'Database\\Factories\\StockMovementFactory',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
        ),
         'constUses' => 
        array (
        ),
      )),
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Database\\Eloquent\\Model',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
        1 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'fillable',
          ),
           'phpDoc' => NULL,
           'type' => NULL,
           'public' => false,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'casts',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'stockmovementtype' => 'App\\Enums\\StockMovementType',
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'stockmovementfactory' => 'Database\\Factories\\StockMovementFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'warehouse',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return BelongsTo<Warehouse, $this>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'stockmovementtype' => 'App\\Enums\\StockMovementType',
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'stockmovementfactory' => 'Database\\Factories\\StockMovementFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'variant',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return BelongsTo<ProductVariant, $this>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'stockmovementtype' => 'App\\Enums\\StockMovementType',
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'stockmovementfactory' => 'Database\\Factories\\StockMovementFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'booted',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Ledger rows are append-only.
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'stockmovementtype' => 'App\\Enums\\StockMovementType',
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'stockmovementfactory' => 'Database\\Factories\\StockMovementFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'void',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Subscription.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Models\\Subscription',
       'phpDoc' => 
      \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
         'phpDocString' => '/**
 * @property SubscriptionStatus $status
 * @property Carbon|null $trial_ends_at
 * @property Carbon|null $current_period_start
 * @property Carbon|null $current_period_end
 * @property Carbon|null $cancelled_at
 */',
         'namespace' => 'App\\Models',
         'uses' => 
        array (
          'subscriptionstatus' => 'App\\Enums\\SubscriptionStatus',
          'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
          'subscriptionfactory' => 'Database\\Factories\\SubscriptionFactory',
          'builder' => 'Illuminate\\Database\\Eloquent\\Builder',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
          'carbon' => 'Illuminate\\Support\\Carbon',
        ),
         'constUses' => 
        array (
        ),
      )),
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Database\\Eloquent\\Model',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
        1 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'fillable',
          ),
           'phpDoc' => NULL,
           'type' => NULL,
           'public' => false,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'casts',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'subscriptionstatus' => 'App\\Enums\\SubscriptionStatus',
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'subscriptionfactory' => 'Database\\Factories\\SubscriptionFactory',
              'builder' => 'Illuminate\\Database\\Eloquent\\Builder',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
              'carbon' => 'Illuminate\\Support\\Carbon',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'plan',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return BelongsTo<Plan, $this>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'subscriptionstatus' => 'App\\Enums\\SubscriptionStatus',
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'subscriptionfactory' => 'Database\\Factories\\SubscriptionFactory',
              'builder' => 'Illuminate\\Database\\Eloquent\\Builder',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
              'carbon' => 'Illuminate\\Support\\Carbon',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'scopeCurrent',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @param  Builder<Subscription>  $query
     * @return Builder<Subscription>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'subscriptionstatus' => 'App\\Enums\\SubscriptionStatus',
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'subscriptionfactory' => 'Database\\Factories\\SubscriptionFactory',
              'builder' => 'Illuminate\\Database\\Eloquent\\Builder',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
              'carbon' => 'Illuminate\\Support\\Carbon',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Builder',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'query',
               'type' => 'Illuminate\\Database\\Eloquent\\Builder',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'isCurrent',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/SubscriptionInvoice.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Models\\SubscriptionInvoice',
       'phpDoc' => 
      \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
         'phpDocString' => '/**
 * @property InvoiceStatus $status
 * @property int $amount_paisa
 * @property Carbon|null $paid_at
 */',
         'namespace' => 'App\\Models',
         'uses' => 
        array (
          'invoicestatus' => 'App\\Enums\\InvoiceStatus',
          'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
          'subscriptioninvoicefactory' => 'Database\\Factories\\SubscriptionInvoiceFactory',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
          'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
          'carbon' => 'Illuminate\\Support\\Carbon',
        ),
         'constUses' => 
        array (
        ),
      )),
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Database\\Eloquent\\Model',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
        1 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'fillable',
          ),
           'phpDoc' => NULL,
           'type' => NULL,
           'public' => false,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'casts',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'invoicestatus' => 'App\\Enums\\InvoiceStatus',
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'subscriptioninvoicefactory' => 'Database\\Factories\\SubscriptionInvoiceFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
              'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
              'carbon' => 'Illuminate\\Support\\Carbon',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'plan',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return BelongsTo<Plan, $this>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'invoicestatus' => 'App\\Enums\\InvoiceStatus',
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'subscriptioninvoicefactory' => 'Database\\Factories\\SubscriptionInvoiceFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
              'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
              'carbon' => 'Illuminate\\Support\\Carbon',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'payments',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return HasMany<Payment, $this>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'invoicestatus' => 'App\\Enums\\InvoiceStatus',
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'subscriptioninvoicefactory' => 'Database\\Factories\\SubscriptionInvoiceFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
              'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
              'carbon' => 'Illuminate\\Support\\Carbon',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'isPaid',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        5 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'amountInBdt',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Tenant.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Models\\Tenant',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Database\\Eloquent\\Model',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
        0 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'fillable',
          ),
           'phpDoc' => NULL,
           'type' => NULL,
           'public' => false,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'casts',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'tenantfactory' => 'Database\\Factories\\TenantFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'users',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return HasMany<User, $this>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'tenantfactory' => 'Database\\Factories\\TenantFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'invitations',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return HasMany<TenantInvitation, $this>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'tenantfactory' => 'Database\\Factories\\TenantFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'subscriptions',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return HasMany<Subscription, $this>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'tenantfactory' => 'Database\\Factories\\TenantFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        5 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'currentSubscription',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * The tenant\'s currently valid subscription (trialing or active), if any.
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'tenantfactory' => 'Database\\Factories\\TenantFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => '?App\\Models\\Subscription',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        6 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'isActive',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/TenantInvitation.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Models\\TenantInvitation',
       'phpDoc' => 
      \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
         'phpDocString' => '/**
 * @property Carbon|null $accepted_at
 * @property Carbon $expires_at
 */',
         'namespace' => 'App\\Models',
         'uses' => 
        array (
          'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
          'tenantinvitationfactory' => 'Database\\Factories\\TenantInvitationFactory',
          'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
          'model' => 'Illuminate\\Database\\Eloquent\\Model',
          'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
          'carbon' => 'Illuminate\\Support\\Carbon',
        ),
         'constUses' => 
        array (
        ),
      )),
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Database\\Eloquent\\Model',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
        1 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'fillable',
          ),
           'phpDoc' => NULL,
           'type' => NULL,
           'public' => false,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'casts',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'tenantinvitationfactory' => 'Database\\Factories\\TenantInvitationFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
              'carbon' => 'Illuminate\\Support\\Carbon',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'inviter',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return BelongsTo<User, $this>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'tenantinvitationfactory' => 'Database\\Factories\\TenantInvitationFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'belongsto' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
              'carbon' => 'Illuminate\\Support\\Carbon',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'isPending',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'isExpired',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/User.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Models\\User',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Foundation\\Auth\\User',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
        1 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
        2 => 'Illuminate\\Notifications\\Notifiable',
        3 => 'Spatie\\Permission\\Traits\\HasRoles',
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'casts',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'userfactory' => 'Database\\Factories\\UserFactory',
              'fillable' => 'Illuminate\\Database\\Eloquent\\Attributes\\Fillable',
              'hidden' => 'Illuminate\\Database\\Eloquent\\Attributes\\Hidden',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'authenticatable' => 'Illuminate\\Foundation\\Auth\\User',
              'notifiable' => 'Illuminate\\Notifications\\Notifiable',
              'hasroles' => 'Spatie\\Permission\\Traits\\HasRoles',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedAttributeNode::__set_state(array(
           'name' => 'Illuminate\\Database\\Eloquent\\Attributes\\Fillable',
           'args' => 
          array (
            0 => '[\'tenant_id\', \'name\', \'email\', \'password\', \'is_active\']',
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedAttributeNode::__set_state(array(
           'name' => 'Illuminate\\Database\\Eloquent\\Attributes\\Hidden',
           'args' => 
          array (
            0 => '[\'password\', \'remember_token\']',
          ),
        )),
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Models/Warehouse.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Models\\Warehouse',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Database\\Eloquent\\Model',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
        0 => 'App\\Models\\Concerns\\BelongsToTenant',
        1 => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'fillable',
          ),
           'phpDoc' => NULL,
           'type' => NULL,
           'public' => false,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'casts',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, string>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'warehousefactory' => 'Database\\Factories\\WarehouseFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'stockLevels',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return HasMany<StockLevel, $this>
     */',
             'namespace' => 'App\\Models',
             'uses' => 
            array (
              'belongstotenant' => 'App\\Models\\Concerns\\BelongsToTenant',
              'warehousefactory' => 'Database\\Factories\\WarehouseFactory',
              'hasfactory' => 'Illuminate\\Database\\Eloquent\\Factories\\HasFactory',
              'model' => 'Illuminate\\Database\\Eloquent\\Model',
              'hasmany' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Database\\Eloquent\\Relations\\HasMany',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/CustomerPolicy.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Policies\\CustomerPolicy',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'viewAny',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'view',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'customer',
               'type' => 'App\\Models\\Customer',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'create',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'update',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'customer',
               'type' => 'App\\Models\\Customer',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'merge',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'customer',
               'type' => 'App\\Models\\Customer',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/OrderPolicy.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Policies\\OrderPolicy',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'viewAny',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'view',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'order',
               'type' => 'App\\Models\\Order',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'create',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'update',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'order',
               'type' => 'App\\Models\\Order',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'transition',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'order',
               'type' => 'App\\Models\\Order',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            2 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'target',
               'type' => 'App\\Enums\\OrderStatus',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        5 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'assign',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'order',
               'type' => 'App\\Models\\Order',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/ProductPolicy.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Policies\\ProductPolicy',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'viewAny',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'view',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'product',
               'type' => 'App\\Models\\Product',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'create',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'update',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'product',
               'type' => 'App\\Models\\Product',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'delete',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'product',
               'type' => 'App\\Models\\Product',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/PurchaseOrderPolicy.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Policies\\PurchaseOrderPolicy',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'viewAny',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'view',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'purchaseOrder',
               'type' => 'App\\Models\\PurchaseOrder',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'create',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'receive',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'purchaseOrder',
               'type' => 'App\\Models\\PurchaseOrder',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'cancel',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'purchaseOrder',
               'type' => 'App\\Models\\PurchaseOrder',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/TenantInvitationPolicy.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Policies\\TenantInvitationPolicy',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'viewAny',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'create',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'delete',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'invitation',
               'type' => 'App\\Models\\TenantInvitation',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/UserPolicy.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Policies\\UserPolicy',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'viewAny',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'deactivate',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'target',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'activate',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'target',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Policies/WarehousePolicy.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Policies\\WarehousePolicy',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'viewAny',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'create',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'update',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'user',
               'type' => 'App\\Models\\User',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'warehouse',
               'type' => 'App\\Models\\Warehouse',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Providers/AppServiceProvider.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Providers\\AppServiceProvider',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Support\\ServiceProvider',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'register',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Register any application services.
     */',
             'namespace' => 'App\\Providers',
             'uses' => 
            array (
              'tenantcontext' => 'App\\Support\\Tenancy\\TenantContext',
              'serviceprovider' => 'Illuminate\\Support\\ServiceProvider',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'boot',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Bootstrap any application services.
     */',
             'namespace' => 'App\\Providers',
             'uses' => 
            array (
              'tenantcontext' => 'App\\Support\\Tenancy\\TenantContext',
              'serviceprovider' => 'Illuminate\\Support\\ServiceProvider',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Providers/BillingServiceProvider.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Providers\\BillingServiceProvider',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\Support\\ServiceProvider',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'register',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Providers/HorizonServiceProvider.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Providers\\HorizonServiceProvider',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Laravel\\Horizon\\HorizonApplicationServiceProvider',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'boot',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Bootstrap any application services.
     */',
             'namespace' => 'App\\Providers',
             'uses' => 
            array (
              'gate' => 'Illuminate\\Support\\Facades\\Gate',
              'horizon' => 'Laravel\\Horizon\\Horizon',
              'horizonapplicationserviceprovider' => 'Laravel\\Horizon\\HorizonApplicationServiceProvider',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'gate',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Register the Horizon gate.
     *
     * This gate determines who can access Horizon in non-local environments.
     */',
             'namespace' => 'App\\Providers',
             'uses' => 
            array (
              'gate' => 'Illuminate\\Support\\Facades\\Gate',
              'horizon' => 'Laravel\\Horizon\\Horizon',
              'horizonapplicationserviceprovider' => 'Laravel\\Horizon\\HorizonApplicationServiceProvider',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Rules/BangladeshiPhone.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Rules\\BangladeshiPhone',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
        0 => 'Illuminate\\Contracts\\Validation\\ValidationRule',
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'validate',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Valid after normalization: 11 digits, starts 01, operator digit 3-9.
     */',
             'namespace' => 'App\\Rules',
             'uses' => 
            array (
              'closure' => 'Closure',
              'validationrule' => 'Illuminate\\Contracts\\Validation\\ValidationRule',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'attribute',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'value',
               'type' => 'mixed',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            2 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'fail',
               'type' => 'Closure',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'normalize',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Normalize user input to the canonical 01XXXXXXXXX form:
     * strips spaces/dashes and a leading +88 / 88 country code.
     */',
             'namespace' => 'App\\Rules',
             'uses' => 
            array (
              'closure' => 'Closure',
              'validationrule' => 'Illuminate\\Contracts\\Validation\\ValidationRule',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => '?string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'value',
               'type' => '?string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Billing/PlanLimitExceededException.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Services\\Billing\\PlanLimitExceededException',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Exception',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => '__construct',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => NULL,
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'metric',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 65,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'limit',
               'type' => '?int',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 65,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'render',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\Response|Symfony\\Component\\HttpFoundation\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Billing/UsageMeterService.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Services\\Billing\\UsageMeterService',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'meters',
          ),
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Metric name => counter returning current usage for a tenant.
     *
     * @var array<string, Closure(Tenant): int>
     */',
             'namespace' => 'App\\Services\\Billing',
             'uses' => 
            array (
              'tenant' => 'App\\Models\\Tenant',
              'closure' => 'Closure',
            ),
             'constUses' => 
            array (
            ),
          )),
           'type' => 'array',
           'public' => false,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'register',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @param  Closure(Tenant): int  $counter
     */',
             'namespace' => 'App\\Services\\Billing',
             'uses' => 
            array (
              'tenant' => 'App\\Models\\Tenant',
              'closure' => 'Closure',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'metric',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'counter',
               'type' => 'Closure',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'has',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'metric',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'metrics',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<int, string>
     */',
             'namespace' => 'App\\Services\\Billing',
             'uses' => 
            array (
              'tenant' => 'App\\Models\\Tenant',
              'closure' => 'Closure',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'usage',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'int',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'metric',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'tenant',
               'type' => 'App\\Models\\Tenant',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        5 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'limit',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * The tenant\'s plan limit for a metric. Null means unlimited — including
     * when the tenant has no current subscription (grace state; see DECISIONS.md).
     */',
             'namespace' => 'App\\Services\\Billing',
             'uses' => 
            array (
              'tenant' => 'App\\Models\\Tenant',
              'closure' => 'Closure',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => '?int',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'metric',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'tenant',
               'type' => 'App\\Models\\Tenant',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        6 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'wouldExceed',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'metric',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'tenant',
               'type' => 'App\\Models\\Tenant',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            2 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'increment',
               'type' => 'int',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => true,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        7 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'ensureCanAdd',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @throws PlanLimitExceededException
     */',
             'namespace' => 'App\\Services\\Billing',
             'uses' => 
            array (
              'tenant' => 'App\\Models\\Tenant',
              'closure' => 'Closure',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'metric',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'tenant',
               'type' => 'App\\Models\\Tenant',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            2 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'increment',
               'type' => 'int',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => true,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Inventory/InsufficientStockException.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Services\\Inventory\\InsufficientStockException',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Exception',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => '__construct',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => NULL,
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'available',
               'type' => 'int',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 65,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'requested',
               'type' => 'int',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 65,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'render',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\Response|Symfony\\Component\\HttpFoundation\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Orders/InvalidOrderTransitionException.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Services\\Orders\\InvalidOrderTransitionException',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Exception',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => '__construct',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => NULL,
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'from',
               'type' => 'App\\Enums\\OrderStatus',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'to',
               'type' => 'App\\Enums\\OrderStatus',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'render',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\Response|Symfony\\Component\\HttpFoundation\\RedirectResponse',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'request',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/BkashGateway.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Services\\Payments\\BkashGateway',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
        0 => 'App\\Services\\Payments\\Contracts\\PaymentGateway',
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => '__construct',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @param  array{app_key: ?string, app_secret: ?string, username: ?string, password: ?string, sandbox: bool}  $config
     */',
             'namespace' => 'App\\Services\\Payments',
             'uses' => 
            array (
              'payment' => 'App\\Models\\Payment',
              'subscriptioninvoice' => 'App\\Models\\SubscriptionInvoice',
              'paymentgateway' => 'App\\Services\\Payments\\Contracts\\PaymentGateway',
              'pendingrequest' => 'Illuminate\\Http\\Client\\PendingRequest',
              'request' => 'Illuminate\\Http\\Request',
              'cache' => 'Illuminate\\Support\\Facades\\Cache',
              'http' => 'Illuminate\\Support\\Facades\\Http',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => NULL,
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'config',
               'type' => 'array',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 2,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'name',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'baseUrl',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'token',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Grant (and cache) an id token for the tokenized checkout API.
     */',
             'namespace' => 'App\\Services\\Payments',
             'uses' => 
            array (
              'payment' => 'App\\Models\\Payment',
              'subscriptioninvoice' => 'App\\Models\\SubscriptionInvoice',
              'paymentgateway' => 'App\\Services\\Payments\\Contracts\\PaymentGateway',
              'pendingrequest' => 'Illuminate\\Http\\Client\\PendingRequest',
              'request' => 'Illuminate\\Http\\Request',
              'cache' => 'Illuminate\\Support\\Facades\\Cache',
              'http' => 'Illuminate\\Support\\Facades\\Http',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'client',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\Http\\Client\\PendingRequest',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        5 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'initiate',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'invoice',
               'type' => 'App\\Models\\SubscriptionInvoice',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'payment',
               'type' => 'App\\Models\\Payment',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        6 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'verify',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'App\\Services\\Payments\\PaymentResult',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'callback',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        7 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'refund',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'App\\Services\\Payments\\RefundResult',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'payment',
               'type' => 'App\\Models\\Payment',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'amountPaisa',
               'type' => 'int',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/Contracts/PaymentGateway.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedInterfaceNode::__set_state(array(
       'name' => 'App\\Services\\Payments\\Contracts\\PaymentGateway',
       'phpDoc' => NULL,
       'extends' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'name',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * The gateway\'s identifier (e.g. "sslcommerz", "bkash").
     */',
             'namespace' => 'App\\Services\\Payments\\Contracts',
             'uses' => 
            array (
              'payment' => 'App\\Models\\Payment',
              'subscriptioninvoice' => 'App\\Models\\SubscriptionInvoice',
              'paymentresult' => 'App\\Services\\Payments\\PaymentResult',
              'refundresult' => 'App\\Services\\Payments\\RefundResult',
              'request' => 'Illuminate\\Http\\Request',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'initiate',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Start a hosted checkout for the invoice and return the redirect URL.
     */',
             'namespace' => 'App\\Services\\Payments\\Contracts',
             'uses' => 
            array (
              'payment' => 'App\\Models\\Payment',
              'subscriptioninvoice' => 'App\\Models\\SubscriptionInvoice',
              'paymentresult' => 'App\\Services\\Payments\\PaymentResult',
              'refundresult' => 'App\\Services\\Payments\\RefundResult',
              'request' => 'Illuminate\\Http\\Request',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'invoice',
               'type' => 'App\\Models\\SubscriptionInvoice',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'payment',
               'type' => 'App\\Models\\Payment',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'verify',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Verify a gateway callback/IPN server-side and return the outcome.
     */',
             'namespace' => 'App\\Services\\Payments\\Contracts',
             'uses' => 
            array (
              'payment' => 'App\\Models\\Payment',
              'subscriptioninvoice' => 'App\\Models\\SubscriptionInvoice',
              'paymentresult' => 'App\\Services\\Payments\\PaymentResult',
              'refundresult' => 'App\\Services\\Payments\\RefundResult',
              'request' => 'Illuminate\\Http\\Request',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'App\\Services\\Payments\\PaymentResult',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'callback',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'refund',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Refund a completed payment (fully or partially).
     */',
             'namespace' => 'App\\Services\\Payments\\Contracts',
             'uses' => 
            array (
              'payment' => 'App\\Models\\Payment',
              'subscriptioninvoice' => 'App\\Models\\SubscriptionInvoice',
              'paymentresult' => 'App\\Services\\Payments\\PaymentResult',
              'refundresult' => 'App\\Services\\Payments\\RefundResult',
              'request' => 'Illuminate\\Http\\Request',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'App\\Services\\Payments\\RefundResult',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'payment',
               'type' => 'App\\Models\\Payment',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'amountPaisa',
               'type' => 'int',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/PaymentGatewayException.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Services\\Payments\\PaymentGatewayException',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'RuntimeException',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/PaymentManager.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Services\\Payments\\PaymentManager',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'available',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @return array<string, string> gateway name => label
     */',
             'namespace' => 'App\\Services\\Payments',
             'uses' => 
            array (
              'paymentgateway' => 'App\\Services\\Payments\\Contracts\\PaymentGateway',
              'invalidargumentexception' => 'InvalidArgumentException',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'array',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'gateway',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'App\\Services\\Payments\\Contracts\\PaymentGateway',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'name',
               'type' => 'string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/PaymentResult.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Services\\Payments\\PaymentResult',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => '__construct',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @param  array<string, mixed>  $raw
     */',
             'namespace' => 'App\\Services\\Payments',
             'uses' => 
            array (
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => NULL,
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'successful',
               'type' => 'bool',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 65,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'invoiceNumber',
               'type' => '?string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => true,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 65,
            )),
            2 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'gatewayTrxId',
               'type' => '?string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => true,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 65,
            )),
            3 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'gatewayPaymentId',
               'type' => '?string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => true,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 65,
            )),
            4 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'amountPaisa',
               'type' => 'int',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => true,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 65,
            )),
            5 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'currency',
               'type' => '?string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => true,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 65,
            )),
            6 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'message',
               'type' => '?string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => true,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 65,
            )),
            7 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'raw',
               'type' => 'array',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => true,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 65,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'failed',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @param  array<string, mixed>  $raw
     */',
             'namespace' => 'App\\Services\\Payments',
             'uses' => 
            array (
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => true,
           'returnType' => 'self',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'message',
               'type' => '?string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => true,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'raw',
               'type' => 'array',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => true,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            2 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'invoiceNumber',
               'type' => '?string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => true,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/RefundResult.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Services\\Payments\\RefundResult',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => '__construct',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @param  array<string, mixed>  $raw
     */',
             'namespace' => 'App\\Services\\Payments',
             'uses' => 
            array (
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => NULL,
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'successful',
               'type' => 'bool',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 65,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'refundRef',
               'type' => '?string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => true,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 65,
            )),
            2 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'message',
               'type' => '?string',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => true,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 65,
            )),
            3 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'raw',
               'type' => 'array',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => true,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 65,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Payments/SslcommerzGateway.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Services\\Payments\\SslcommerzGateway',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
        0 => 'App\\Services\\Payments\\Contracts\\PaymentGateway',
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => '__construct',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * @param  array{store_id: ?string, store_password: ?string, sandbox: bool}  $config
     */',
             'namespace' => 'App\\Services\\Payments',
             'uses' => 
            array (
              'payment' => 'App\\Models\\Payment',
              'subscriptioninvoice' => 'App\\Models\\SubscriptionInvoice',
              'paymentgateway' => 'App\\Services\\Payments\\Contracts\\PaymentGateway',
              'request' => 'Illuminate\\Http\\Request',
              'http' => 'Illuminate\\Support\\Facades\\Http',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => NULL,
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'config',
               'type' => 'array',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 2,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'name',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'baseUrl',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => false,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'initiate',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'string',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'invoice',
               'type' => 'App\\Models\\SubscriptionInvoice',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'payment',
               'type' => 'App\\Models\\Payment',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'verify',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'App\\Services\\Payments\\PaymentResult',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'callback',
               'type' => 'Illuminate\\Http\\Request',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        5 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'refund',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'App\\Services\\Payments\\RefundResult',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'payment',
               'type' => 'App\\Models\\Payment',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'amountPaisa',
               'type' => 'int',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Support/Tenancy/TenantContext.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\Support\\Tenancy\\TenantContext',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => NULL,
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedPropertiesNode::__set_state(array(
           'names' => 
          array (
            0 => 'tenant',
          ),
           'phpDoc' => NULL,
           'type' => '?App\\Models\\Tenant',
           'public' => false,
           'private' => false,
           'static' => false,
           'readonly' => false,
           'abstract' => false,
           'final' => false,
           'publicSet' => false,
           'protectedSet' => false,
           'privateSet' => false,
           'virtual' => false,
           'attributes' => 
          array (
          ),
           'hooks' => 
          array (
          ),
        )),
        1 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'set',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'void',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'tenant',
               'type' => '?App\\Models\\Tenant',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
        2 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'get',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => '?App\\Models\\Tenant',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        3 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'id',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => '?int',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        4 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'check',
           'phpDoc' => NULL,
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'bool',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
        5 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'runAs',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Run a callback under a given tenant, restoring the previous tenant afterwards.
     */',
             'namespace' => 'App\\Support\\Tenancy',
             'uses' => 
            array (
              'tenant' => 'App\\Models\\Tenant',
              'permissionregistrar' => 'Spatie\\Permission\\PermissionRegistrar',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'mixed',
           'parameters' => 
          array (
            0 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'tenant',
               'type' => 'App\\Models\\Tenant',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
            1 => 
            \PHPStan\Dependency\ExportedNode\ExportedParameterNode::__set_state(array(
               'name' => 'callback',
               'type' => 'callable',
               'byRef' => false,
               'variadic' => false,
               'hasDefault' => false,
               'attributes' => 
              array (
              ),
               'phpDoc' => NULL,
               'flags' => 0,
            )),
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/View/Components/AppLayout.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\View\\Components\\AppLayout',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\View\\Component',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'render',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Get the view / contents that represents the component.
     */',
             'namespace' => 'App\\View\\Components',
             'uses' => 
            array (
              'component' => 'Illuminate\\View\\Component',
              'view' => 'Illuminate\\View\\View',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\View\\View',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
  '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/View/Components/GuestLayout.php' => 
  array (
    0 => 
    \PHPStan\Dependency\ExportedNode\ExportedClassNode::__set_state(array(
       'name' => 'App\\View\\Components\\GuestLayout',
       'phpDoc' => NULL,
       'abstract' => false,
       'final' => false,
       'extends' => 'Illuminate\\View\\Component',
       'implements' => 
      array (
      ),
       'usedTraits' => 
      array (
      ),
       'traitUseAdaptations' => 
      array (
      ),
       'statements' => 
      array (
        0 => 
        \PHPStan\Dependency\ExportedNode\ExportedMethodNode::__set_state(array(
           'name' => 'render',
           'phpDoc' => 
          \PHPStan\Dependency\ExportedNode\ExportedPhpDocNode::__set_state(array(
             'phpDocString' => '/**
     * Get the view / contents that represents the component.
     */',
             'namespace' => 'App\\View\\Components',
             'uses' => 
            array (
              'component' => 'Illuminate\\View\\Component',
              'view' => 'Illuminate\\View\\View',
            ),
             'constUses' => 
            array (
            ),
          )),
           'byRef' => false,
           'public' => true,
           'private' => false,
           'abstract' => false,
           'final' => false,
           'static' => false,
           'returnType' => 'Illuminate\\View\\View',
           'parameters' => 
          array (
          ),
           'attributes' => 
          array (
          ),
        )),
      ),
       'attributes' => 
      array (
      ),
    )),
  ),
); },
];
