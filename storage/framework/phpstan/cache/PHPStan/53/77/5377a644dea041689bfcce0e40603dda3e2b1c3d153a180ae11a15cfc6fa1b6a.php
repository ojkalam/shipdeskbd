<?php declare(strict_types = 1);

// odsl-/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Reporting/DashboardMetrics.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Services\Reporting\DashboardMetrics
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.5.8-e6ef1835bb95dc041a502b1c96f437d749599759f639c17c40107317559ea3d6',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Services\\Reporting\\DashboardMetrics',
        'filename' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Reporting/DashboardMetrics.php',
      ),
    ),
    'namespace' => 'App\\Services\\Reporting',
    'name' => 'App\\Services\\Reporting\\DashboardMetrics',
    'shortName' => 'DashboardMetrics',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 13,
    'endLine' => 148,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => NULL,
    'implementsClassNames' => 
    array (
    ),
    'traitClassNames' => 
    array (
    ),
    'immediateConstants' => 
    array (
      'CACHE_MINUTES' => 
      array (
        'declaringClassName' => 'App\\Services\\Reporting\\DashboardMetrics',
        'implementingClassName' => 'App\\Services\\Reporting\\DashboardMetrics',
        'name' => 'CACHE_MINUTES',
        'modifiers' => 2,
        'type' => NULL,
        'value' => 
        array (
          'code' => '5',
          'attributes' => 
          array (
            'startLine' => 15,
            'endLine' => 15,
            'startTokenPos' => 56,
            'startFilePos' => 296,
            'endTokenPos' => 56,
            'endFilePos' => 296,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 15,
        'endLine' => 15,
        'startColumn' => 5,
        'endColumn' => 38,
      ),
    ),
    'immediateProperties' => 
    array (
    ),
    'immediateMethods' => 
    array (
      'kpis' => 
      array (
        'name' => 'kpis',
        'parameters' => 
        array (
          'tenant' => 
          array (
            'name' => 'tenant',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'App\\Models\\Tenant',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 22,
            'endLine' => 22,
            'startColumn' => 26,
            'endColumn' => 39,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * KPI numbers for the dashboard (cached per tenant).
 *
 * @return array<string, mixed>
 */',
        'startLine' => 22,
        'endLine' => 62,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Services\\Reporting',
        'declaringClassName' => 'App\\Services\\Reporting\\DashboardMetrics',
        'implementingClassName' => 'App\\Services\\Reporting\\DashboardMetrics',
        'currentClassName' => 'App\\Services\\Reporting\\DashboardMetrics',
        'aliasName' => NULL,
      ),
      'courierPerformance' => 
      array (
        'name' => 'courierPerformance',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @return array<int, array{courier: string, total: int, delivered: int, returned: int, success_rate: ?float}>
 */',
        'startLine' => 67,
        'endLine' => 91,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'App\\Services\\Reporting',
        'declaringClassName' => 'App\\Services\\Reporting\\DashboardMetrics',
        'implementingClassName' => 'App\\Services\\Reporting\\DashboardMetrics',
        'currentClassName' => 'App\\Services\\Reporting\\DashboardMetrics',
        'aliasName' => NULL,
      ),
      'ordersOverTime' => 
      array (
        'name' => 'ordersOverTime',
        'parameters' => 
        array (
          'tenant' => 
          array (
            'name' => 'tenant',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'App\\Models\\Tenant',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 98,
            'endLine' => 98,
            'startColumn' => 36,
            'endColumn' => 49,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Daily order counts + delivered revenue for the last 30 days (cached).
 *
 * @return array{labels: array<int, string>, orders: array<int, int>, revenue: array<int, float>}
 */',
        'startLine' => 98,
        'endLine' => 129,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Services\\Reporting',
        'declaringClassName' => 'App\\Services\\Reporting\\DashboardMetrics',
        'implementingClassName' => 'App\\Services\\Reporting\\DashboardMetrics',
        'currentClassName' => 'App\\Services\\Reporting\\DashboardMetrics',
        'aliasName' => NULL,
      ),
      'channelSplit' => 
      array (
        'name' => 'channelSplit',
        'parameters' => 
        array (
          'tenant' => 
          array (
            'name' => 'tenant',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'App\\Models\\Tenant',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 136,
            'endLine' => 136,
            'startColumn' => 34,
            'endColumn' => 47,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Order counts per channel for the last 30 days (cached).
 *
 * @return array<string, int>
 */',
        'startLine' => 136,
        'endLine' => 147,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Services\\Reporting',
        'declaringClassName' => 'App\\Services\\Reporting\\DashboardMetrics',
        'implementingClassName' => 'App\\Services\\Reporting\\DashboardMetrics',
        'currentClassName' => 'App\\Services\\Reporting\\DashboardMetrics',
        'aliasName' => NULL,
      ),
    ),
    'traitsData' => 
    array (
      'aliases' => 
      array (
      ),
      'modifiers' => 
      array (
      ),
      'precedences' => 
      array (
      ),
      'hashes' => 
      array (
      ),
    ),
  ),
));