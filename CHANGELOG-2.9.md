CHANGELOG for 7x Prime 2.9
==========================

This file documents all notable changes between 7x Prime 2.9 (forked from
Symfony 2.8.52) and the original upstream Symfony 2.8.x series.

7x Prime is an independent project maintained by 7x (se7enx.com).
It is NOT affiliated with Fabien Potencier or the upstream Symfony project.

---

2.9.0.1 (unreleased)
--------------------

### PHP 7.4 to 8.6 support

 * **PHP range widened to `^7.4 || ^8.0`** (was `^8.0`). Nothing that 2.9.0.0
   supported is dropped: PHP 8.0 to 8.5 stay supported, and 8.6 is now tested.
 * Tested on PHP 7.4, 8.0, 8.1, 8.2, 8.3, 8.4, 8.5 and 8.6.
 * Session handlers (`Pdo`, `LegacyPdo`, `Memcache`, `Memcached`, `MongoDb`,
   `Null`, `WriteCheck`, Doctrine `DbalSessionHandler`, `SessionHandlerProxy`):
   `read()` and `gc()` no longer declare the PHP 8-only `string|false` /
   `int|false` union return types; they carry `#[\ReturnTypeWillChange]`
   instead, so they load on PHP 7.4 and stay free of deprecations on 8.1+.
   Subclasses that declare those return types keep working.
 * `ArrayAccess` / `Iterator` implementations (`Form\FormView`,
   `Form\FormErrorIterator`, `Form\Util\OrderedHashMap(Iterator)`,
   `EventDispatcher\GenericEvent`, `DomCrawler\Form`, `Templating\PhpEngine`,
   `Intl` `RingBuffer` and `ArrayAccessibleResourceBundle`): the `mixed`
   return and parameter types, which PHP 7.4 reads as a class name, are replaced
   by `#[\ReturnTypeWillChange]`.
 * PrimeMigrateBundle: `static` return type and a `match` expression replaced
   by PHP 7.4 equivalents (`@return $this`, a conditional expression).
 * `symfony/polyfill-php80` is now required, providing `str_contains()`,
   `str_starts_with()`, `str_ends_with()`, `get_debug_type()` and `\ValueError`
   on PHP 7.4.

### Fixes

 * Reflection `setAccessible(true)` calls removed in 2.9.0.0 are back,
   guarded by `PHP_VERSION_ID < 80100` (a no-op since 8.1, deprecated in
   8.5). PHP 7.4 and 8.0 need them: without them `PropertyNormalizer`,
   `PropertyMetadata`, `ExceptionListener`, `AssetExtension`,
   `AssetsHelper`, `TableHelper`, `FatalErrorException`,
   `ConfigDebugCommand` and the PhpUnit bridge's `DeprecationErrorHandler`
   failed on private and protected members.
 * Form `NumberToLocalizedStringTransformer` and
   `PercentToLocalizedStringTransformer`: since PHP 8.4
   `NumberFormatter::parse()` reports a byte offset, so the "unrecognized
   characters" message lost characters after a multibyte grouping
   separator (`"oo8"` instead of `"foo8"`). Fixed for PHP 8.4+.
 * Twig bridge: the `trans` and `transchoice` tags pass the template
   `Source` to `SyntaxError`; with Twig 2 a template name there turned the
   syntax error into a `TypeError`.
 * Debug `ErrorHandler::handleFatalError()` stops probing the exception
   handler stack when a handler it already collected comes back, instead
   of looping until memory runs out.
 * VarDumper `ReflectionCaster`: parameters of internal functions dump on
   PHP 7 (PHP 7 throws a plain `Exception` from `getDefaultValue()` there).

### Test suite

 * The `tty` group (console question/dialog helpers, TTY processes) and
   the new `network` group (reason phrases against the live IANA
   registry) are left out of the default run; CI runs `tty` under a
   pseudo-terminal and `network` as an informational step. The live
   registry now uses the RFC 9110 phrases for 413 ("Content Too Large")
   and 422 ("Unprocessable Content"); `Response::$statusTexts` keeps the
   2.8 phrases.
 * The bundled IANA registry schema accepts the current registry format.
 * Tests that only PHPUnit 10+ could run use version-neutral helpers on
   PHPUnit 9: a new `ExpectUserDeprecationMessageTrait` in the PhpUnit
   bridge (autoload-dev), test-name and test-double helpers, and attributes
   that shared a line with a brace now have their own line.
 * `ErrorHandlerTest::testHandleFatalErrorOnHHVM` no longer hangs the
   suite (it ran out of memory on PHP 7.4 to 8.4 and was skipped on 8.5+);
   it runs on every PHP version.
 * The `doctrine/doctrine-bundle` dev dependency is limited to 1.6 (1.10
   clashes with doctrine/dbal 2.13 console options).
 * `phpunit.9.xml.dist` reports PHP warnings and notices instead of
   converting them to exceptions, as PHPUnit 10+ does.
 * The `ocramius/proxy-manager` dev dependency is limited to `~0.4|~1.0`
   (the ProxyManager bridge is written against `Zend\Code`; 2.x uses
   laminas-code).

 * Test metadata: every PHPUnit 11 attribute now sits on its own line (written
   on the declaration line, PHP 7.4 read it as a comment that swallowed the
   declaration), and each is mirrored as the equivalent docblock annotation
   (`@dataProvider`, `@group`, `@depends`, `@requires`,
   `@preserveGlobalState`, `@runInSeparateProcess`), so PHPUnit 9.6 and
   PHPUnit 11 see the same metadata. PHPUnit 10+ ignores the annotations
   whenever attributes are present.
 * New `phpunit.9.xml.dist`: the same suite, exclusions and groups for
   PHPUnit 9.6 on PHP 7.4 to 8.1. `phpunit.xml.dist` stays the PHPUnit 11.5
   configuration for PHP 8.2+.
 * The `\Memcache` test double with the PHP 8 memcache extension signatures
   moved to `HttpFoundation/Tests/Session/Storage/Handler/Fixtures/MemcacheMock.php`
   and is loaded on PHP 8 only; PHP 7.4 mocks `\Memcache` directly.
 * Two `fn() => throw` closures in tests rewritten as plain closures.

### Continuous integration

 * New GitHub Actions workflow `.github/workflows/ci.yml` (push, pull request,
   `workflow_dispatch`): PHP 7.4 to 8.6 matrix on `ubuntu-latest` with
   `shivammathur/setup-php`; `composer validate`, `php -l` on every source
   file, `composer update` with insecure packages blocked
   (`config.audit.block-insecure`), a blocking `composer audit`, and the full
   PHPUnit suite (9.6 on PHP 7.4 to 8.1, 11.5 on PHP 8.2+).

---

2.9.0 (2026-05-10)
-------------------

### Product / Identity

 * Rebranded from **Symfony (v2)** to **7x Prime (v2.9)**.
 * `composer.json`: package name changed from `symfony/symfony` to
   `se7enxweb/prime`.
 * Homepage set to `https://se7enx.com`.
 * Authors: 7x (se7enxweb) <info@se7enx.com> added as primary author;
   Fabien Potencier and contributors remain credited.

### PHP 8 Compatibility

 * **Minimum PHP raised to ^8.0** (was `>=5.3.9`).  PHP 8.5.6 is the
   tested and recommended runtime.
 * Fixed ~330 implicit nullable parameter declarations across the entire
   `src/` tree (`Type $param = null` → `?Type $param = null`).  Affected
   components include (but are not limited to):
   - HttpFoundation (Cookie, Response, HeaderBag, Session)
   - HttpKernel (all DataCollectors, all HTTP Exceptions)
   - Security (Core & Http exceptions)
   - DependencyInjection, Config, Console, Filesystem, Finder, Form,
     Routing, Translation, VarDumper, Yaml
 * Fixed PHP 8 reserved-keyword class names in the Validator component:
   - `Symfony\Component\Validator\Constraints\False` — replaced with
     `class_alias(IsFalse::class, …)`.
   - `Symfony\Component\Validator\Constraints\Null`  — replaced with
     `class_alias(IsNull::class, …)`.
   - `Symfony\Component\Validator\Constraints\True`  — replaced with
     `class_alias(IsTrue::class, …)`.
 * Fixed `$GLOBALS` pass-by-reference in
   `VarDumper/Tests/CliDumperTest.php` (forbidden in PHP 8.1+).
 * Removed all PHP 5.x version-guard dead code from
   `NativeSessionStorage` (`PHP_VERSION_ID` blocks for PHP < 5.4 / 5.5).

### PrimeMigrateBundle — Migration Helper Commands

A new bundle `Symfony\Bundle\PrimeMigrateBundle` ships with 7x Prime 2.9 to assist
developers migrating existing Symfony 2.x applications to this release.  All commands
live under the `prime:migrate:*` namespace.

#### Commands

 * **`prime:migrate:check`** — consolidated compatibility scan (all checks in one pass).
   Prints a one-line summary per check with issue counts and suggests the correct
   `--fix` command for each failing check.  Supports `--verbose` for per-file detail.

 * **`prime:migrate:nullable`** — implicit nullable type scanner and auto-fixer.
   Detects `SomeType $param = null` signatures and rewrites them to `?SomeType $param = null`.
   Supports `--fix` (write files) and `--fix --dry-run` (preview without writing).

 * **`prime:migrate:forms`** — string form type alias scanner and auto-fixer.
   Detects `->add('name', 'text')` style calls and rewrites them to FQCN
   (`TextType::class`).  Injects the required `use` statements alphabetically.
   Supports `--fix` and `--fix --dry-run`.
   *Bug fix (2.9.0):* `injectUseStatements()` now anchors on top-level `use` lines
   only (column 0) — prevents spurious injection inside class bodies after
   `use TraitName;` trait-use statements.

 * **`prime:migrate:constraints`** — reserved-keyword Validator constraint name
   scanner and auto-fixer.  Detects `Constraints\True`, `Constraints\False`,
   `Constraints\Null` (and the bare `new True(` form) and rewrites them to the
   canonical `IsTrue` / `IsFalse` / `IsNull` equivalents.
   Supports `--fix` and `--fix --dry-run`.

 * **`prime:migrate:twig`** — Twig 1.x `Twig_*` legacy class reference scanner
   and auto-fixer.  Detects Twig 1.x underscore-namespace class names and rewrites
   them to the Twig 2+ `Twig\…` PSR-4 equivalents.
   Supports `--fix` and `--fix --dry-run`.
   Known-replacement map (19 entries):

   | Legacy name | PSR-4 replacement |
   |---|---|
   | `Twig_Extension` | `Twig\Extension\AbstractExtension` |
   | `Twig_SimpleFilter` | `Twig\TwigFilter` |
   | `Twig_SimpleFunction` | `Twig\TwigFunction` |
   | `Twig_SimpleTest` | `Twig\TwigTest` |
   | `Twig_Environment` | `Twig\Environment` |
   | `Twig_Loader_Filesystem` | `Twig\Loader\FilesystemLoader` |
   | `Twig_Loader_Array` | `Twig\Loader\ArrayLoader` |
   | `Twig_Filter_Method` | `Twig\TwigFilter` |
   | `Twig_Function_Method` | `Twig\TwigFunction` |
   | `Twig_Node` | `Twig\Node\Node` |
   | `Twig_Error_Runtime` | `Twig\Error\RuntimeError` |
   | `Twig_Error_Loader` | `Twig\Error\LoaderError` |
   | `Twig_Error_Syntax` | `Twig\Error\SyntaxError` |
   | `Twig_Template` | `Twig\Template` |
   | `Twig_Extension_Core` | `Twig\Extension\CoreExtension` |
   | `Twig_Extension_Escaper` | `Twig\Extension\EscaperExtension` |
   | `Twig_Extension_Optimizer` | `Twig\Extension\OptimizerExtension` |
   | `Twig_LoaderInterface` | `Twig\Loader\LoaderInterface` |
   | `Twig_Markup` | `Twig\Markup` |

   References not in the map are left unchanged and noted as requiring manual
   review.  The leading backslash (`\Twig_Extension`) is preserved in the output.

 * **`prime:migrate:yaml`** — YAML `!php/object:` tag scanner and auto-fixer.
   Detects `!php/object:` and `!!php/object:` YAML tags and strips the tag prefix,
   leaving the serialised string as a plain YAML value.  Consuming code must then
   call `unserialize()` explicitly.  Supports `--fix` and `--fix --dry-run`.

 * **`prime:migrate:report`** — full migration status report.  Supports `--format`
   (text, html, json) and `--output` (save to file).

#### Self-Scan Exclusion

All `prime:migrate:*` file iterators exclude the entire
`src/Symfony/Bundle/PrimeMigrateBundle/` tree from scans.  Command source files
contain the old names as literal strings (in maps, help text, and test fixtures)
and must never be scanned or auto-fixed.

#### Test Suite

 * `ScannerTraitTest` covers all scanner and fixer methods: `scanNullable`,
   `scanForms`, `scanConstraints`, `scanYaml`, `scanTwig`, `applyConstraintsFix`,
   `applyYamlFix`, `applyTwigFix`, `injectUseStatements`, and all non-static helpers.
 * 223 tests, 483 assertions — 0 failures, 0 errors under PHP 8.5.6 / PHPUnit 11.5.

### Dependency Changes

 * Replaced `twig/twig` with `se7enxweb/twig` (`~1.34|~2.4`).
 * Removed obsolete polyfill packages that are no-ops on PHP 8:
   - `symfony/polyfill-php54`
   - `symfony/polyfill-php55`
   - `symfony/polyfill-php56`
   - `symfony/polyfill-php70`
   - `symfony/polyfill-apcu`
   - `symfony/polyfill-util`
 * `branch-alias` updated: `dev-2.9 → 2.9-dev` (was `dev-master → 2.8-dev`).

### Security Fixes

 * **YAML — PHP object injection (CWE-502):**
   `Yaml/Inline.php` now passes `['allowed_classes' => false]` to
   `unserialize()` when deserialising `!php/object:` or `!!php/object:`
   tags.  This prevents gadget-chain exploitation even when
   `$objectSupport` is `true`.

 * **Cookie SameSite attribute (CWE-352 — CSRF):**
   `HttpFoundation/Cookie.php` now accepts a `$sameSite` constructor
   parameter (default `'Lax'`).  The `__toString()` serialisation and the
   `Response` `setcookie()` call both honour this value, including PHP 8's
   options-array form of `setcookie()`.

 * **HTTP response splitting — CRLF injection (CWE-113):**
   `HttpFoundation/HeaderBag::set()` now strips `\r` and `\n` from all
   header values before storage, eliminating HTTP response-splitting
   vectors.

 * **Session hardening:**
   `NativeSessionStorage::start()` now calls `ini_set()` before
   `session_start()` to enforce:
   - `session.cookie_httponly = 1`
   - `session.cookie_samesite = Lax`
   - `session.use_strict_mode = 1`

### PHP 8.5 / PHPUnit 11 Compatibility (test suite — zero failures/errors)

The following fixes were made to vendor libraries and test files to achieve a
clean PHPUnit 11.5 run under PHP 8.5.6 (0 errors, 0 failures, 0 warnings,
0 deprecations attributable to framework code).

#### ZendFramework Bridge (zend-code)

 * **ParameterReflection::getClass()** — eliminated infinite recursion: the
   method previously called `$this->getType()`, which called `$this->getClass()`
   in turn.  Fixed by delegating to the native `parent::getType()` (i.e.
   `ReflectionParameter::getType()`).
 * **ParameterReflection::getType()** — removed calls to the PHP 8.1-deprecated
   `ReflectionParameter::isArray()`, `isCallable()`, and `getClass()` methods.
   Introspection now uses `parent::getType()` exclusively.
 * **ClassReflection::getStartLine()** — added `#[\ReturnTypeWillChange]`
   attribute to suppress the PHP 8.1 covariant-return-type deprecation notice.

#### OcramiusProxyManager

 * **ParameterGenerator::extractParameterType()** — replaced deprecated
   `isArray()` / `isCallable()` / `getClass()` calls with `getType()`-based
   introspection for PHP 8.1+ compatibility.
 * **ParameterGenerator::getGeneratedType()** — corrected handling of the
   nullable-type prefix (`?`) when generating proxy method signatures.
 * **SetProxyInitializer (LazyLoadingGhost)** — changed `setType('Closure')`
   to `setType('?Closure')`: the `$initializer` property is nullable and PHP
   8 enforces that the declared type matches.
 * **SetProxyInitializer (LazyLoadingValueHolder)** — same nullable Closure
   fix as above.

#### DoctrineBridge (doctrine/common — ProxyGenerator)

 * **ProxyGenerator template** — updated the generated proxy class stub to
   declare `$initializer` and `$cloner` as `?\Closure` (nullable) instead of
   `\Closure`, matching PHP 8 property-type strictness for null-initialised
   properties.

#### SensioFrameworkExtraBundle

 * **ParamConverterListener** — replaced all uses of the PHP 8.1-deprecated
   `ReflectionParameter::getClass()` with `getType()`-based logic throughout
   the listener, including handling of union types and built-in types.

#### DoctrineDBAL (doctrine/dbal — PDOSqlite)

 * **PDOSqlite\\Driver** — PHP 8.4 split the monolithic `PDO` class into
   dedicated driver subclasses (e.g. `Pdo\Sqlite`).  The driver now detects
   `instanceof \Pdo\Sqlite` in addition to the legacy path, and falls back
   gracefully via `@$pdo->sqliteCreateFunction()` when the method may not
   exist.

#### DoctrineORM

 * **SqlWalker** — corrected `$resultAlias` handling: the variable correctly
   stays `null` when not set; null-coalescing (`?? ''`) is applied only at
   the array-access points in `scalarResultAliasMap`, preventing lookup
   corruption that caused 26 test errors.
 * **UnitOfWork** — reverted an erroneous `continue 2` (which targeted a
   non-existent outer loop level) back to `break` inside a `switch` statement
   nested within a `foreach`.

#### Process Component

 * **UnixPipes::readPipes()** — prefixed `fread()` with the error-suppression
   operator (`@fread(...)`) to silence the `EAGAIN` / EIO (errno=5) notice
   that PHP 8.5 emits when reading from a closed PTY file descriptor during
   process teardown.

#### Finder Component (tests)

 * **SortableIteratorTest** — replaced `file_get_contents(self::toAbsolute('.git'))`
   with `touch(self::toAbsolute('.git'))`.  Reading a directory path via
   `file_get_contents()` triggers a deprecation/warning in PHP 8.5 and was
   semantically wrong (the test only needed the path to exist, not its
   contents).

#### Translation Component (tests)

 * **JsonFileDumperTest** — removed an obsolete `if (PHP_VERSION_ID < 50400)`
   guard that skipped the entire test on PHP < 5.4.  The `json_encode()`
   flags parameter has been supported since PHP 5.3.0; under PHP 8.5 the
   guard evaluated to `false` and the test body was never reached, causing
   it to be permanently marked incomplete.

#### PropertyInfo Component (tests)

 * **PhpDocExtractorTest / OmittedParamTagTypeDocBlock** — moved the
   `OmittedParamTagTypeDocBlock` class out of the test file and into its own
   dedicated fixture file (`Tests/Fixtures/OmittedParamTagTypeDocBlock.php`).
   The phpdocumentor/reflection library uses a PHP 5-era PHPParser (v1.x) to
   parse source files for docblock extraction.  When it was directed at the
   test file — which contains the PHP 8.0 attribute syntax
   `#[\PHPUnit\Framework\Attributes\DataProvider(...)]` — it caught a
   `PHPParser_Error` and echoed `Parse Error: Syntax error, unexpected
   T_NS_SEPARATOR, expecting T_FUNCTION on line 33` to stdout, polluting the
   PHPUnit progress output.  The new fixture file contains only PHP 5-
   compatible syntax, eliminating the parse-error noise entirely.
