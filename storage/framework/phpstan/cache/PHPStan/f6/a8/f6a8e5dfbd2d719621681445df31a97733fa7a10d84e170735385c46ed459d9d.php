<?php declare(strict_types = 1);

// odsl-/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Shipments/DispatchOrder.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Actions\Shipments\DispatchOrder
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.5.8-1c69bbb922f25230cd418a627262c9c82edc0851224e4cd3529ada8e53f371f6',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Actions\\Shipments\\DispatchOrder',
        'filename' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Actions/Shipments/DispatchOrder.php',
      ),
    ),
    'namespace' => 'App\\Actions\\Shipments',
    'name' => 'App\\Actions\\Shipments\\DispatchOrder',
    'shortName' => 'DispatchOrder',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 14,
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
      'REQUIRED_META' => 
      array (
        'declaringClassName' => 'App\\Actions\\Shipments\\DispatchOrder',
        'implementingClassName' => 'App\\Actions\\Shipments\\DispatchOrder',
        'name' => 'REQUIRED_META',
        'modifiers' => 2,
        'type' => NULL,
        'value' => 
        array (
          'code' => '[\'pathao\' => [\'pathao_city_id\', \'pathao_zone_id\', \'pathao_area_id\'], \'redx\' => [\'redx_area_id\', \'redx_area_name\'], \'steadfast\' => []]',
          'attributes' => 
          array (
            'startLine' => 19,
            'endLine' => 23,
            'startTokenPos' => 63,
            'startFilePos' => 428,
            'endTokenPos' => 100,
            'endFilePos' => 591,
          ),
        ),
        'docComment' => '/**
 * Meta keys a courier needs before a shipment can be booked.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 19,
        'endLine' => 23,
        'startColumn' => 5,
        'endColumn' => 6,
      ),
    ),
    'immediateProperties' => 
    array (
    ),
    'immediateMethods' => 
    array (
      'handle' => 
      array (
        'name' => 'handle',
        'parameters' => 
        array (
          'order' => 
          array (
            'name' => 'order',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'App\\Models\\Order',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 34,
            'endLine' => 34,
            'startColumn' => 28,
            'endColumn' => 39,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'account' => 
          array (
            'name' => 'account',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'App\\Models\\CourierAccount',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 34,
            'endLine' => 34,
            'startColumn' => 42,
            'endColumn' => 64,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'meta' => 
          array (
            'name' => 'meta',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 34,
                'endLine' => 34,
                'startTokenPos' => 127,
                'startFilePos' => 971,
                'endTokenPos' => 128,
                'endFilePos' => 972,
              ),
            ),
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'array',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 34,
            'endLine' => 34,
            'startColumn' => 67,
            'endColumn' => 82,
            'parameterIndex' => 2,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'App\\Models\\Shipment',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Create a pending shipment for an approved/packed order and queue the
 * consignment booking. Area mappings fall back to (and are cached on)
 * the customer\'s courier_area_map.
 *
 * @param  array<string, mixed>  $meta
 *
 * @throws CourierException
 */',
        'startLine' => 34,
        'endLine' => 81,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => true,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Actions\\Shipments',
        'declaringClassName' => 'App\\Actions\\Shipments\\DispatchOrder',
        'implementingClassName' => 'App\\Actions\\Shipments\\DispatchOrder',
        'currentClassName' => 'App\\Actions\\Shipments\\DispatchOrder',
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