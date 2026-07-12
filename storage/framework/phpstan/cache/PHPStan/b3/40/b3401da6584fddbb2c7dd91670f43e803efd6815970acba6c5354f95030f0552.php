<?php declare(strict_types = 1);

// osfsl-/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../picqer/php-barcode-generator/src/BarcodeGeneratorPNG.php-PHPStan\BetterReflection\Reflection\ReflectionClass-Picqer\Barcode\BarcodeGeneratorPNG
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-86bf1211438c06038eda3ce8ca36f855512fc03848502a2268d00b6fc4f43b62-8.5.8-6.70.0.3',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'Picqer\\Barcode\\BarcodeGeneratorPNG',
        'filename' => '/Users/kalam/Allprojects/toloapps/shipdeskbd/vendor/composer/../picqer/php-barcode-generator/src/BarcodeGeneratorPNG.php',
      ),
    ),
    'namespace' => 'Picqer\\Barcode',
    'name' => 'Picqer\\Barcode\\BarcodeGeneratorPNG',
    'shortName' => 'BarcodeGeneratorPNG',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => NULL,
    'attributes' => 
    array (
    ),
    'startLine' => 7,
    'endLine' => 55,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'Picqer\\Barcode\\BarcodeGenerator',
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
      'useImagick' => 
      array (
        'declaringClassName' => 'Picqer\\Barcode\\BarcodeGeneratorPNG',
        'implementingClassName' => 'Picqer\\Barcode\\BarcodeGeneratorPNG',
        'name' => 'useImagick',
        'modifiers' => 2,
        'type' => 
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
                  'name' => 'bool',
                  'isIdentifier' => true,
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
        'default' => 
        array (
          'code' => 'null',
          'attributes' => 
          array (
            'startLine' => 9,
            'endLine' => 9,
            'startTokenPos' => 31,
            'startFilePos' => 174,
            'endTokenPos' => 31,
            'endFilePos' => 177,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 9,
        'endLine' => 9,
        'startColumn' => 5,
        'endColumn' => 39,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
    ),
    'immediateMethods' => 
    array (
      'getBarcode' => 
      array (
        'name' => 'getBarcode',
        'parameters' => 
        array (
          'barcode' => 
          array (
            'name' => 'barcode',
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
            'startLine' => 22,
            'endLine' => 22,
            'startColumn' => 32,
            'endColumn' => 46,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'type' => 
          array (
            'name' => 'type',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 22,
            'endLine' => 22,
            'startColumn' => 49,
            'endColumn' => 53,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'widthFactor' => 
          array (
            'name' => 'widthFactor',
            'default' => 
            array (
              'code' => '2',
              'attributes' => 
              array (
                'startLine' => 22,
                'endLine' => 22,
                'startTokenPos' => 56,
                'startFilePos' => 826,
                'endTokenPos' => 56,
                'endFilePos' => 826,
              ),
            ),
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'int',
                'isIdentifier' => true,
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
            'startColumn' => 56,
            'endColumn' => 75,
            'parameterIndex' => 2,
            'isOptional' => true,
          ),
          'height' => 
          array (
            'name' => 'height',
            'default' => 
            array (
              'code' => '30',
              'attributes' => 
              array (
                'startLine' => 22,
                'endLine' => 22,
                'startTokenPos' => 65,
                'startFilePos' => 843,
                'endTokenPos' => 65,
                'endFilePos' => 844,
              ),
            ),
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'int',
                'isIdentifier' => true,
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
            'startColumn' => 78,
            'endColumn' => 93,
            'parameterIndex' => 3,
            'isOptional' => true,
          ),
          'foregroundColor' => 
          array (
            'name' => 'foregroundColor',
            'default' => 
            array (
              'code' => '[0, 0, 0]',
              'attributes' => 
              array (
                'startLine' => 22,
                'endLine' => 22,
                'startTokenPos' => 74,
                'startFilePos' => 872,
                'endTokenPos' => 82,
                'endFilePos' => 880,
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
            'startLine' => 22,
            'endLine' => 22,
            'startColumn' => 96,
            'endColumn' => 129,
            'parameterIndex' => 4,
            'isOptional' => true,
          ),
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
 * Return a PNG image representation of barcode (requires GD or Imagick library).
 *
 * @param string $barcode code to print
 * @param BarcodeGenerator::TYPE_* $type (string) type of barcode
 * @param int $widthFactor Width of a single bar element in pixels.
 * @param int $height Height of a single bar element in pixels.
 * @param array $foregroundColor RGB (0-255) foreground color for bar elements (background is transparent).
 * @return string image data or false in case of error.
 * @throws UnknownTypeException
 */',
        'startLine' => 22,
        'endLine' => 38,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Picqer\\Barcode',
        'declaringClassName' => 'Picqer\\Barcode\\BarcodeGeneratorPNG',
        'implementingClassName' => 'Picqer\\Barcode\\BarcodeGeneratorPNG',
        'currentClassName' => 'Picqer\\Barcode\\BarcodeGeneratorPNG',
        'aliasName' => NULL,
      ),
      'useImagick' => 
      array (
        'name' => 'useImagick',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'void',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Force the use of Imagick image extension
 */',
        'startLine' => 43,
        'endLine' => 46,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Picqer\\Barcode',
        'declaringClassName' => 'Picqer\\Barcode\\BarcodeGeneratorPNG',
        'implementingClassName' => 'Picqer\\Barcode\\BarcodeGeneratorPNG',
        'currentClassName' => 'Picqer\\Barcode\\BarcodeGeneratorPNG',
        'aliasName' => NULL,
      ),
      'useGd' => 
      array (
        'name' => 'useGd',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'void',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Force the use of the GD image library
 */',
        'startLine' => 51,
        'endLine' => 54,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'Picqer\\Barcode',
        'declaringClassName' => 'Picqer\\Barcode\\BarcodeGeneratorPNG',
        'implementingClassName' => 'Picqer\\Barcode\\BarcodeGeneratorPNG',
        'currentClassName' => 'Picqer\\Barcode\\BarcodeGeneratorPNG',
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