<?php

namespace Bayfront\MimeTypes;

class MimeType
{

    /**
     * Default MIME types, keyed by lowercase file extension.
     *
     * See: https://developer.mozilla.org/en-US/docs/Web/HTTP/Guides/MIME_types/Common_types
     * Also see: https://www.iana.org/assignments/media-types/media-types.xhtml
     *
     * @var array<string, string>
     */
    private const MIME_TYPES = [
        '3g2' => 'video/3gpp2',
        '3gp' => 'video/3gpp',
        '7z' => 'application/x-7z-compressed',
        'aac' => 'audio/aac',
        'abw' => 'application/x-abiword',
        'aep' => 'application/octet-stream',
        'aet' => 'application/octet-stream',
        'afdesign' => 'application/octet-stream',
        'afphoto' => 'application/octet-stream',
        'afpub' => 'application/octet-stream',
        'ai' => 'application/postscript',
        'aif' => 'audio/aiff',
        'aiff' => 'audio/aiff',
        'ait' => 'application/postscript',
        'apng' => 'image/apng',
        'arc' => 'application/x-freearc',
        'avi' => 'video/x-msvideo',
        'avif' => 'image/avif',
        'azw' => 'application/vnd.amazon.ebook',
        'band' => 'application/octet-stream',
        'bin' => 'application/octet-stream',
        'bmp' => 'image/bmp',
        'bz' => 'application/x-bzip',
        'bz2' => 'application/x-bzip2',
        'cda' => 'application/x-cdf',
        'csh' => 'application/x-csh',
        'css' => 'text/css',
        'csv' => 'text/csv',
        'doc' => 'application/msword',
        'docm' => 'application/vnd.ms-word.document.macroEnabled.12',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'eml' => 'message/rfc822',
        'eot' => 'application/vnd.ms-fontobject',
        'epub' => 'application/epub+zip',
        'fcpbundle' => 'application/octet-stream',
        'fcpevent' => 'application/octet-stream',
        'fcpproject' => 'application/octet-stream',
        'fdf' => 'application/vnd.fdf',
        'flac' => 'audio/flac',
        'gif' => 'image/gif',
        'gz' => 'application/gzip',
        'heic' => 'image/heic',
        'heif' => 'image/heif',
        'htm' => 'text/html',
        'html' => 'text/html',
        'ico' => 'image/vnd.microsoft.icon',
        'ics' => 'text/calendar',
        'idml' => 'application/vnd.adobe.indesign-idml-package',
        'imovieproj' => 'application/octet-stream',
        'indd' => 'application/octet-stream',
        'jar' => 'application/java-archive',
        'jpeg' => 'image/jpeg',
        'jpg' => 'image/jpeg',
        'js' => 'text/javascript',
        'json' => 'application/json',
        'jsonld' => 'application/ld+json',
        'jxl' => 'image/jxl',
        'key' => 'application/vnd.apple.keynote',
        'logic' => 'application/octet-stream',
        'logicx' => 'application/octet-stream',
        'lrcat' => 'application/octet-stream',
        'lrtemplate' => 'application/octet-stream',
        'm4a' => 'audio/mp4',
        'm4v' => 'video/x-m4v',
        'md' => 'text/markdown',
        'mid' => 'audio/midi',
        'midi' => 'audio/midi',
        'mjs' => 'text/javascript',
        'mkv' => 'video/x-matroska',
        'mov' => 'video/quicktime',
        'mp3' => 'audio/mpeg',
        'mp4' => 'video/mp4',
        'mpeg' => 'video/mpeg',
        'mpg' => 'video/mpeg',
        'mpkg' => 'application/vnd.apple.installer+xml',
        'numbers' => 'application/vnd.apple.numbers',
        'odp' => 'application/vnd.oasis.opendocument.presentation',
        'ods' => 'application/vnd.oasis.opendocument.spreadsheet',
        'odt' => 'application/vnd.oasis.opendocument.text',
        'oga' => 'audio/ogg',
        'ogg' => 'audio/ogg',
        'ogv' => 'video/ogg',
        'ogx' => 'application/ogg',
        'opus' => 'audio/opus',
        'otf' => 'font/otf',
        'pages' => 'application/vnd.apple.pages',
        'pdf' => 'application/pdf',
        'php' => 'application/x-httpd-php',
        'png' => 'image/png',
        'ppt' => 'application/vnd.ms-powerpoint',
        'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'prproj' => 'application/octet-stream',
        'psb' => 'image/vnd.adobe.photoshop',
        'psd' => 'image/vnd.adobe.photoshop',
        'rar' => 'application/vnd.rar',
        'rtf' => 'application/rtf',
        'sh' => 'application/x-sh',
        'svg' => 'image/svg+xml',
        'swf' => 'application/x-shockwave-flash',
        'tar' => 'application/x-tar',
        'tgz' => 'application/gzip',
        'tif' => 'image/tiff',
        'tiff' => 'image/tiff',
        'ts' => 'video/mp2t',
        'tsv' => 'text/tab-separated-values',
        'ttf' => 'font/ttf',
        'txt' => 'text/plain',
        'vcf' => 'text/vcard',
        'vsd' => 'application/vnd.visio',
        'wasm' => 'application/wasm',
        'wav' => 'audio/wav',
        'weba' => 'audio/webm',
        'webm' => 'video/webm',
        'webmainifest' => 'application/manifest+json', // Misspelling of webmanifest, kept for backwards compatibility
        'webmanifest' => 'application/manifest+json',
        'webp' => 'image/webp',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
        'xd' => 'application/octet-stream',
        'xfdf' => 'application/vnd.adobe.xfdf',
        'xhtml' => 'application/xhtml+xml',
        'xls' => 'application/vnd.ms-excel',
        'xlsm' => 'application/vnd.ms-excel.sheet.macroEnabled.12',
        'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'xml' => 'text/xml',
        'xul' => 'application/vnd.mozilla.xul+xml',
        'xz' => 'application/x-xz',
        'yaml' => 'application/x-yaml',
        'yml' => 'application/x-yaml',
        'zip' => 'application/zip',
        'zst' => 'application/zstd',
    ];

    /**
     * @var array<int|string, string>
     */
    private static array $mime_types = self::MIME_TYPES;

    /**
     * Return array of all MIME types.
     *
     * @return array<int|string, string>
     */
    public static function getMimeTypes(): array
    {
        return self::$mime_types;
    }

    /**
     * Adds new MIME type definitions.
     *
     * Extensions are matched case-insensitively, and any leading period is ignored.
     * Existing definitions for the same extension are replaced.
     * PHP stores numeric extensions (such as 264) as integer keys.
     * Definitions are stored statically, so they apply to every caller in the current process.
     *
     * @param array<int|string, string> $types (Array whose keys are the file extension and values are the MIME type string)
     * @return void
     */
    public static function addMimeType(array $types): void
    {
        foreach ($types as $extension => $type) {
            self::$mime_types[self::normalizeExtension((string)$extension)] = $type;
        }
    }

    /**
     * Restore the default MIME type definitions, removing any added with addMimeType().
     *
     * @return void
     */
    public static function resetMimeTypes(): void
    {
        self::$mime_types = self::MIME_TYPES;
    }

    /**
     * Return lowercase extension of a given file, or empty string if not existing.
     *
     * Any directory path (using / or \ as separator) is ignored.
     *
     * @param string $file
     * @return string
     */
    public static function getExtension(string $file): string
    {

        $separator = max((int)strrpos($file, '/'), (int)strrpos($file, '\\'));
        $dot = strrpos($file, '.', $separator);

        if ($dot === false) {
            return '';
        }

        return strtolower(substr($file, $dot + 1));

    }

    /**
     * Checks if a file has a given extension.
     *
     * The comparison is case-insensitive, and any leading period in the extension is ignored.
     *
     * @param string $extension
     * @param string $file
     * @return bool
     */
    public static function hasExtension(string $extension, string $file): bool
    {
        return self::getExtension($file) === strtolower(ltrim($extension, '.')); // Inlined for performance
    }

    /**
     * Get MIME type from file extension.
     *
     * The extension is matched case-insensitively, and any leading period is ignored.
     *
     * @param string $extension
     * @param string $default (Default MIME type to return if none found for given extension)
     * @return string
     */
    public static function fromExtension(string $extension, string $default = 'application/octet-stream'): string
    {
        // Stored extensions are already normalized, so try the given extension before normalizing it
        return self::$mime_types[$extension] ?? self::$mime_types[strtolower(ltrim($extension, '.'))] ?? $default;
    }

    /**
     * Get MIME type from file name.
     *
     * @param string $file
     * @param string $default (Default MIME type to return if none found for given extension)
     * @return string
     */
    public static function fromFile(string $file, string $default = 'application/octet-stream'): string
    {
        // getExtension() returns a normalized extension
        return self::$mime_types[self::getExtension($file)] ?? $default;
    }

    /**
     * Lowercase extension without leading period.
     *
     * @param string $extension
     * @return string
     */
    private static function normalizeExtension(string $extension): string
    {
        return strtolower(ltrim($extension, '.'));
    }

}
