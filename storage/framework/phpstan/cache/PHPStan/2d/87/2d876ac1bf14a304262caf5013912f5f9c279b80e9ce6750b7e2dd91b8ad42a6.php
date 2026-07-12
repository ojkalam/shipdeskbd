<?php declare(strict_types = 1);

// odsl-/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Couriers/Contracts/CourierAdapter.php-PHPStan\BetterReflection\Reflection\ReflectionClass-App\Services\Couriers\Contracts\CourierAdapter
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6.70.0.3-8.5.8-85b97dcefe24bde350fd435901fca34608cd3d718e282560b94e12238db27f0a',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'App\\Services\\Couriers\\Contracts\\CourierAdapter',
        'filename' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/app/Services/Couriers/Contracts/CourierAdapter.php',
      ),
    ),
    'namespace' => 'App\\Services\\Couriers\\Contracts',
    'name' => 'App\\Services\\Couriers\\Contracts\\CourierAdapter',
    'shortName' => 'CourierAdapter',
    'isInterface' => true,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 12,
    'endLine' => 57,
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
      'name' => 
      array (
        'name' => 'name',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * The courier\'s identifier (e.g. "steadfast", "pathao", "redx").
 */',
        'startLine' => 17,
        'endLine' => 17,
        'startColumn' => 5,
        'endColumn' => 35,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Services\\Couriers\\Contracts',
        'declaringClassName' => 'App\\Services\\Couriers\\Contracts\\CourierAdapter',
        'implementingClassName' => 'App\\Services\\Couriers\\Contracts\\CourierAdapter',
        'currentClassName' => 'App\\Services\\Couriers\\Contracts\\CourierAdapter',
        'aliasName' => NULL,
      ),
      'createShipment' => 
      array (
        'name' => 'createShipment',
        'parameters' => 
        array (
          'shipment' => 
          array (
            'name' => 'shipment',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'App\\Models\\Shipment',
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
            'startColumn' => 36,
            'endColumn' => 53,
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
            'name' => 'App\\Services\\Couriers\\CourierResponse',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Book a consignment for the shipment. Returns consignment/tracking id + fee.
 */',
        'startLine' => 22,
        'endLine' => 22,
        'startColumn' => 5,
        'endColumn' => 72,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Services\\Couriers\\Contracts',
        'declaringClassName' => 'App\\Services\\Couriers\\Contracts\\CourierAdapter',
        'implementingClassName' => 'App\\Services\\Couriers\\Contracts\\CourierAdapter',
        'currentClassName' => 'App\\Services\\Couriers\\Contracts\\CourierAdapter',
        'aliasName' => NULL,
      ),
      'getStatus' => 
      array (
        'name' => 'getStatus',
        'parameters' => 
        array (
          'shipment' => 
          array (
            'name' => 'shipment',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'App\\Models\\Shipment',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 27,
            'endLine' => 27,
            'startColumn' => 31,
            'endColumn' => 48,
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
            'name' => 'App\\Services\\Couriers\\ShipmentStatusResult',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Fetch and normalize the courier-side status for a booked shipment.
 */',
        'startLine' => 27,
        'endLine' => 27,
        'startColumn' => 5,
        'endColumn' => 72,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Services\\Couriers\\Contracts',
        'declaringClassName' => 'App\\Services\\Couriers\\Contracts\\CourierAdapter',
        'implementingClassName' => 'App\\Services\\Couriers\\Contracts\\CourierAdapter',
        'currentClassName' => 'App\\Services\\Couriers\\Contracts\\CourierAdapter',
        'aliasName' => NULL,
      ),
      'cancelShipment' => 
      array (
        'name' => 'cancelShipment',
        'parameters' => 
        array (
          'shipment' => 
          array (
            'name' => 'shipment',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'App\\Models\\Shipment',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 33,
            'endLine' => 33,
            'startColumn' => 36,
            'endColumn' => 53,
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
            'name' => 'App\\Services\\Couriers\\CourierResponse',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Cancel a booked shipment (couriers without a cancel API return an
 * unsuccessful response with an explanatory message).
 */',
        'startLine' => 33,
        'endLine' => 33,
        'startColumn' => 5,
        'endColumn' => 72,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Services\\Couriers\\Contracts',
        'declaringClassName' => 'App\\Services\\Couriers\\Contracts\\CourierAdapter',
        'implementingClassName' => 'App\\Services\\Couriers\\Contracts\\CourierAdapter',
        'currentClassName' => 'App\\Services\\Couriers\\Contracts\\CourierAdapter',
        'aliasName' => NULL,
      ),
      'coverageAreas' => 
      array (
        'name' => 'coverageAreas',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'Illuminate\\Support\\Collection',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Coverage areas (cities/zones/areas) to cache locally. Couriers with a
 * free-text address model return an empty collection.
 *
 * @return Collection<int, array{type: string, external_id: string, name: string, parent_external_id: ?string, raw: array<string, mixed>}>
 */',
        'startLine' => 41,
        'endLine' => 41,
        'startColumn' => 5,
        'endColumn' => 48,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Services\\Couriers\\Contracts',
        'declaringClassName' => 'App\\Services\\Couriers\\Contracts\\CourierAdapter',
        'implementingClassName' => 'App\\Services\\Couriers\\Contracts\\CourierAdapter',
        'currentClassName' => 'App\\Services\\Couriers\\Contracts\\CourierAdapter',
        'aliasName' => NULL,
      ),
      'successRate' => 
      array (
        'name' => 'successRate',
        'parameters' => 
        array (
          'phone' => 
          array (
            'name' => 'phone',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'string',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 46,
            'endLine' => 46,
            'startColumn' => 33,
            'endColumn' => 45,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionUnionType',
          'data' => 
          array (
            'types' => 
            array (
              0 => 
              array (
                'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                'data' => 
                array (
                  'name' => 'App\\Services\\Couriers\\DeliveryHistory',
                  'isIdentifier' => false,
                ),
              ),
              1 => 
              array (
                'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                'data' => 
                array (
                  'name' => 'null',
                  'isIdentifier' => true,
                ),
              ),
            ),
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Delivery success history for a phone number, or null if unsupported.
 */',
        'startLine' => 46,
        'endLine' => 46,
        'startColumn' => 5,
        'endColumn' => 65,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Services\\Couriers\\Contracts',
        'declaringClassName' => 'App\\Services\\Couriers\\Contracts\\CourierAdapter',
        'implementingClassName' => 'App\\Services\\Couriers\\Contracts\\CourierAdapter',
        'currentClassName' => 'App\\Services\\Couriers\\Contracts\\CourierAdapter',
        'aliasName' => NULL,
      ),
      'requiresAreaMapping' => 
      array (
        'name' => 'requiresAreaMapping',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'bool',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Whether shipments need a cached area mapping (ids) before dispatch.
 */',
        'startLine' => 51,
        'endLine' => 51,
        'startColumn' => 5,
        'endColumn' => 48,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Services\\Couriers\\Contracts',
        'declaringClassName' => 'App\\Services\\Couriers\\Contracts\\CourierAdapter',
        'implementingClassName' => 'App\\Services\\Couriers\\Contracts\\CourierAdapter',
        'currentClassName' => 'App\\Services\\Couriers\\Contracts\\CourierAdapter',
        'aliasName' => NULL,
      ),
      'normalizeStatus' => 
      array (
        'name' => 'normalizeStatus',
        'parameters' => 
        array (
          'courierStatus' => 
          array (
            'name' => 'courierStatus',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'string',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 56,
            'endLine' => 56,
            'startColumn' => 37,
            'endColumn' => 57,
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
            'name' => 'App\\Enums\\ShipmentStatus',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Map a courier-side status string to the internal shipment status.
 */',
        'startLine' => 56,
        'endLine' => 56,
        'startColumn' => 5,
        'endColumn' => 75,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'App\\Services\\Couriers\\Contracts',
        'declaringClassName' => 'App\\Services\\Couriers\\Contracts\\CourierAdapter',
        'implementingClassName' => 'App\\Services\\Couriers\\Contracts\\CourierAdapter',
        'currentClassName' => 'App\\Services\\Couriers\\Contracts\\CourierAdapter',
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