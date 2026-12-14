<?php

declare(strict_types=1);

#############################################################################
# musicBrainzPHP                                ed (github user: duck7000)  #
# written by ed (github user: duck7000)                                     #
# ------------------------------------------------------------------------- #
# This program is free software; you can redistribute and/or modify it      #
# under the terms of the GNU General Public License (see doc/LICENSE)       #
#############################################################################

namespace Music;

use Psr\Log\LoggerInterface;
use Psr\SimpleCache\CacheInterface;

/**
 * Get coverArt from specific release or release group ID on musicBrainz API
 * @author ed (github user: duck7000)
 */
class Cover extends MdbBase
{

    protected array $coverArt = array();
    /**
     * @param Config $config OPTIONAL override default config
     * @param LoggerInterface $logger OPTIONAL override default logger `\Imdb\Logger` with a custom one
     * @param CacheInterface $cache OPTIONAL override the default cache with any PSR-16 cache.
     */
    public function __construct(?Config $config = null, ?LoggerInterface $logger = null, ?CacheInterface $cache = null)
    {
        parent::__construct($config, $logger, $cache);
    }

    /**
     * Fetch Cover art from coverartarchive.org
     * @param string $id release or release group id
     * @param bool $group true: get release group cover urls, false: get release cover urls
     * @return array
     *      [coverArt]  array()
     *          [front] array()
     *              [id]            string 22307139959
     *              [originalUrl]   string https://coverartarchive.org/release/095e2e2e-60c4-4f9f-a14a-2cc1b468bf66/22307139959.jpg
     *              [thumbUrl]      string https://coverartarchive.org/release/095e2e2e-60c4-4f9f-a14a-2cc1b468bf66/22307139959-250.jpg
     *              [mediumUrl]     string https://coverartarchive.org/release/095e2e2e-60c4-4f9f-a14a-2cc1b468bf66/22307139959-500.jpg
     *              [largeUrl]      string https://coverartarchive.org/release/095e2e2e-60c4-4f9f-a14a-2cc1b468bf66/22307139959-1200.jpg
     *          [back] array()
     *              [id]            string 22307139959
     *              [originalUrl]   string https://coverartarchive.org/release/095e2e2e-60c4-4f9f-a14a-2cc1b468bf66/22307139959.jpg
     *              [thumbUrl]      string https://coverartarchive.org/release/095e2e2e-60c4-4f9f-a14a-2cc1b468bf66/22307139959-250.jpg
     *              [mediumUrl]     string https://coverartarchive.org/release/095e2e2e-60c4-4f9f-a14a-2cc1b468bf66/22307139959-500.jpg
     *              [largeUrl]      string https://coverartarchive.org/release/095e2e2e-60c4-4f9f-a14a-2cc1b468bf66/22307139959-1200.jpg
     *          [booklet] array()
     *              [0] array()
     *                  [id]            string 22307139959
     *                  [originalUrl]   string https://coverartarchive.org/release/095e2e2e-60c4-4f9f-a14a-2cc1b468bf66/22307139959.jpg
     *                  [thumbUrl]      string https://coverartarchive.org/release/095e2e2e-60c4-4f9f-a14a-2cc1b468bf66/22307139959-250.jpg
     *                  [mediumUrl]     string https://coverartarchive.org/release/095e2e2e-60c4-4f9f-a14a-2cc1b468bf66/22307139959-500.jpg
     *                  [largeUrl]      string https://coverartarchive.org/release/095e2e2e-60c4-4f9f-a14a-2cc1b468bf66/22307139959-1200.jpg
     *              [1] array()
     *                  [id]            string 22307139959
     *                  [originalUrl]   string https://coverartarchive.org/release/095e2e2e-60c4-4f9f-a14a-2cc1b468bf66/22307139959.jpg
     *                  [thumbUrl]      string https://coverartarchive.org/release/095e2e2e-60c4-4f9f-a14a-2cc1b468bf66/22307139959-250.jpg
     *                  [mediumUrl]     string https://coverartarchive.org/release/095e2e2e-60c4-4f9f-a14a-2cc1b468bf66/22307139959-500.jpg
     *                  [largeUrl]      string https://coverartarchive.org/release/095e2e2e-60c4-4f9f-a14a-2cc1b468bf66/22307139959-1200.jpg
     */
    public function fetchCoverArt(string $id, bool $group): array
    {
        // Data request
        if ($group !== false) {
            $data = $this->api->doCoverArtLookupRelGroup($id);
        } else {
            $data = $this->api->doCoverArtLookup($id);
        }
        if (
            empty($data->images)
        ) {
            return $this->coverArt;
        }
        foreach ($data->images as $value) {
            $type = $value->types[0] ? lcfirst($value->types[0]) : 'unknown';
            // image 250
            $thumbUrl = '';
            if (!empty($value->thumbnails->{'250'})) {
                $thumbUrl = $this->checkHttp($value->thumbnails->{'250'});
            } elseif (!empty($value->thumbnails->small)) {
                $thumbUrl = $this->checkHttp($value->thumbnails->small);
            }
            // image 500
            $mediumUrl = '';
            if (!empty($value->thumbnails->{'500'})) {
                $mediumUrl = $this->checkHttp($value->thumbnails->{'500'});
            } elseif (!empty($value->thumbnails->large)) {
                $mediumUrl = $this->checkHttp($value->thumbnails->large);
            }
            // image 1200
            $largeUrl = '';
            if (!empty($value->thumbnails->{'1200'})) {
                $largeUrl = $this->checkHttp($value->thumbnails->{'1200'});
            }
            $images = array(
                'id' => $value->id ?? null,
                'originalUrl' => isset($value->image) ? $this->checkHttp($value->image) : null,
                'thumbUrl' => $thumbUrl,
                'mediumUrl' => $mediumUrl,
                'largeUrl' => $largeUrl
            );
            if (
                $type == 'front'
                || $type == 'back'
            ) {
                $this->coverArt[$type] = $images;
            } else {
                $this->coverArt[$type][] = $images;
            }
        }
        return $this->coverArt;
    }
    
    /**
     * Change http to https (coverarttarget returns random http or https so this causes browser warnings)
     * @note not sure this is still happening?
     * @param string $inputUrl
     * @return string
     */
    private function checkHttp(string $inputUrl): string
    {
        $splitUrl = explode(":", $inputUrl, 2);
        return 'https:' . $splitUrl[1];
    }

}
