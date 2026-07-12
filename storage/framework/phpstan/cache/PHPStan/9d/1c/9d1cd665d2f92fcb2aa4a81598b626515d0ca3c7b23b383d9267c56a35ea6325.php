<?php declare(strict_types = 1);

// odsl-/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Accounting/ProfitabilityReport.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Services\Accounting\ProfitabilityReport
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.5.8-b84cea37ebf6e5f7648abe3073e0befadf493b8793cc9f34936f8bc2bddbe01c',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Services\\Accounting\\ProfitabilityReport',
        'filename' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Accounting/ProfitabilityReport.php',
      ),
    ),
    'namespace' => 'App\\Services\\Accounting',
    'name' => 'App\\Services\\Accounting\\ProfitabilityReport',
    'shortName' => 'ProfitabilityReport',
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
    'endLine' => 82,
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
    ),
    'immediateProperties' => 
    array (
    ),
    'immediateMethods' => 
    array (
      'forMonth' => 
      array (
        'name' => 'forMonth',
        'parameters' => 
        array (
          'month' => 
          array (
            'name' => 'month',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'Illuminate\\Support\\Carbon',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 21,
            'endLine' => 21,
            'startColumn' => 30,
            'endColumn' => 42,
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
 * Per-channel P&L for a month:
 * revenue (delivered orders) − COGS (variant cost price) − delivery fees − expenses.
 *
 * @return array{channels: array<string, array<string, int>>, general_expenses_paisa: int, totals: array<string, int>}
 */',
        'startLine' => 21,
        'endLine' => 81,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Services\\Accounting',
        'declaringClassName' => 'App\\Services\\Accounting\\ProfitabilityReport',
        'implementingClassName' => 'App\\Services\\Accounting\\ProfitabilityReport',
        'currentClassName' => 'App\\Services\\Accounting\\ProfitabilityReport',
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