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
 * A title on musicBrainz API
 * @author ed (github user: duck7000)
 */
class Title extends MdbBase
{

    protected array $results = array();
    protected Cover $art;

    /**
     * @param string $id musicBrainz id
     * @param Config $config OPTIONAL override default config
     * @param CacheInterface $cache OPTIONAL override the default cache with any PSR-16 cache.
     */
    public function __construct(string $id, ?Config $config = null, ?LoggerInterface $logger = null, ?CacheInterface $cache = null)
    {
        parent::__construct($config, $logger, $cache);
        $this->setid($id);
        $this->art = new Cover();
    }

    /**
     * Fetch all data of a mbID
     * @return array
     *      [id] string 095e2e2e-60c4-4f9f-a14a-2cc1b468bf66
     *      [title] string Nightclubbing
     *      [artist] array()
     *          [name]      string Grace Jones
     *          [id]        string b1c124b3-cf60-41a6-8699-92728c8a3fe0
     *          [alias]     array()
     *              [0] string AC DC
     *              [1] string AC-DC
     *              [2] string AC.DC
     *              [3] string AC/DC
     *              [4] string AC?DC
     *      [year]              int 1987
     *      [date]              string 1987-10-01 (this is the date of this specific release)
     *      [firstReleaseDate]  string 1980-07-25 (this is the release group first release date)
     *      [country]           string Europe
     *      [length]            int 2288
     *      [barcode]           int 4007192534814
     *      [annotation]        string Manufactured in Germany by Record Service GmbH, Alsdorf.
     *      [disambiguation]    string price code CA 835
     *      [status]            string Official
     *      [packaging]         string Jewel Case
     *      [primaryType]       string Album
     *      [secondaryTypes]    array()
     *          [0] string Compilation
     *      [releaseGroupId] string c9673ff0-15b5-394d-a5ec-3d2a27dfce83
     *      [genres] array()
     *          [0] => art pop
     *          [1] => dub
     *      [releaseGroupGenres] array()
     *          [0] string ballad
     *          [1] string pop
     *          [2] string schlager
     *      [releaseGroupUrls] => Array
     *          [0] => array()
     *              [type] string
     *              [url] string
     *      [tags] array()
     *          [0] string art pop
     *          [1] string dub
     *      [labels] array()
     *          [0] array()
     *              [name]      string Island
     *              [id]        string dfd92cd3-4888-46d2-b968-328b1feb2642
     *              [type]      string Imprint
     *              [code]      string 407
     *              [catalog]   string 253 481
     *      [media] array()
     *          [0] array()
     *              [mediumTitle]   string live from atlantic studios
     *              [format]        string CD
     *              [tracks] array()
     *                  [0] array()
     *                      [id]        string 5f76ca86-a0ab-4674-acdf-aa8a19042100
     *                      [number]    int 1
     *                      [title]     string Walking in the Rain
     *                      [artist]    array()
     *                          [0] array()
     *                              [name]          string Kutmasta Kurt
     *                              [id]            string abf9f319-da2f-4fdf-a3e4-40c4d0b0075d
     *                              [joinphrase]    string feat.
     *              [length] int 258
     *              [discids] array()
     *                  [0] string 8VcyV_HgVNgXje7IgY6NndMP8Tk-
     *                  [1] string GI8Gdv0JZhh9yZyvQMvrauUbz.I-
     *                  [2] string IC7ydeqKPjdd8u7ptRItLGG0wZ0-
     *      [relations] array()
     *          [credits] array()
     *              [instrument] array()
     *                  [begin] string 1977-01
     *                  [end]   string 1977-02
     *                  [artist] array()
     *                      [name]              string Mark Evans
     *                      [id]                string 6d3da6cf-d443-4ebc-9eac-98456bc2def3
     *                      [disambiguation]    string Australian bass guitarist
     *                  [attributes] array()
     *                      [0] string bass guitar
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
    public function fetchData(): array
    {
        // Data request
        $data = $this->api->doLookup($this->mbID);
        if (empty($data)) {
            return $this->results;
        }
        // Secondary Types
        $secondaryTypes = array();
        if (!empty($data->{'release-group'}->{'secondary-types'})) {
            foreach ($data->{'release-group'}->{'secondary-types'} as $secType) {
                if (!empty($secType)) {
                    $secondaryTypes[] = $secType;
                }
            }
        }
        // Artist
        $artistResults = array();
        if (!empty($data->{'artist-credit'})) {
            foreach ($data->{'artist-credit'} as $credit) {
                $aliases = array();
                if (!empty($credit->artist->aliases)) {
                    foreach ($credit->artist->aliases as $alias) {
                        if (!empty($alias->name)) {
                            $aliases[] = $alias->name;
                        }
                    }
                }
                $artistResults[] = array(
                    'name' => $credit->artist->name ?? null,
                    'id' => $credit->artist->id ?? null,
                    'alias' => $aliases
                );
            }
        }
        // Genres
        $genresResults = array();
        if (!empty($data->genres)) {
            foreach ($data->genres as $genre) {
                if (!empty($genre->name)) {
                    $genresResults[] = $genre->name;
                }
            }
        }
        // Release-group Genres
        $releaseGroupGenresResults = array();
        if (!empty($data->{'release-group'}->genres)) {
            foreach ($data->{'release-group'}->genres as $relGenre) {
                if (!empty($relGenre->name)) {
                    $releaseGroupGenresResults[] = $relGenre->name;
                }
            }
        }
        // Release-group relations external urls
        $releaseGroupUrlsResults = array();
        if (!empty($data->{'release-group'}->relations)) {
            foreach ($data->{'release-group'}->relations as $relUrl) {
                if (!empty($relUrl->url->resource)) {
                    $releaseGroupUrlsResults[] = array(
                        'type' => $relUrl->type ?? null,
                        'url' => $relUrl->url->resource ?? null
                    );
                }
            }
        }
        // Tags
        $tagsResults = array();
        if (!empty($data->tags)) {
            foreach ($data->tags as $tag) {
                if (!empty($tag->name)) {
                    $tagsResults[] = $tag->name;
                }
            }
        }
        // Relations
        $relationsResults = array();
        if (!empty($data->relations)) {
            foreach ($data->relations as $relation) {
                if (!empty($relation->{'target-type'})) {
                    if ($relation->{'target-type'} == "artist") {
                        // attributes
                        $attributes = array();
                        if (!empty($relation->attributes)) {
                            foreach ($relation->attributes as $attribute) {
                                if (!empty($attribute)) {
                                    $attributes[] = $attribute;
                                }
                            }
                        }
                        // Artist
                        $artist = array();
                        if (!empty($relation->artist)) {
                            $artist = array(
                                'name' => $relation->artist->name ?? null,
                                'id' => $relation->artist->id ?? null,
                                'disambiguation' => $relation->artist->disambiguation ?? null
                            );
                        }
                        $categoryId = $relation->type ?? 'unknown';
                        $relationsResults['credits'][$categoryId][] = array(
                            'begin' => $relation->begin ?? null,
                            'end' => $relation->end ?? null,
                            'artist' => $artist,
                            'attributes' => $attributes
                        );
                    }
                }
            }
        }
        // Labels
        $labelsResults = array();
        if (!empty($data->{'label-info'})) {
            foreach ($data->{'label-info'} as $label) {
                $labelsResults[] = array(
                    'name' => $label->label->name ?? null,
                    'id' => $label->label->id ?? null,
                    'type' => $label->label->type ?? null,
                    'code' => $label->label->{'label-code'} ?? null,
                    'catalog' => $label->{'catalog-number'} ?? null
                );
            }
        }
        // Media
        $mediaResults = array();
        if (!empty($data->media)) {
            foreach ($data->media as $medium) {
                // Tracks
                $cdTracks = array();
                $tracktotal = 0;
                if (!empty($medium->tracks)) {
                    foreach ($medium->tracks as $track) {
                        // Artist
                        $artistTrackCredit = array();
                        if (!empty($track->{'artist-credit'})) {
                            foreach ($track->{'artist-credit'} as $trackCredit) {
                                $artistTrackCredit[] = array(
                                    'name' => $trackCredit->artist->name ?? null,
                                    'id' => $trackCredit->artist->id ?? null,
                                    'joinphrase' => $trackCredit->joinphrase ?? null
                                );
                            }
                        }
                        $cdTracks[] = array(
                            'id' => $track->id ?? null,
                            'number' => $track->number ?? null,
                            'title' => $track->title ?? null,
                            'artist' => $artistTrackCredit,
                            'length' => isset($track->length) ? (int) round($track->length / 1000) : null
                        );
                        $tracktotal = $tracktotal + (int) ($track->length / 1000);
                    }
                }
                // Discids
                $discids = array();
                if (!empty($medium->discs)) {
                    foreach ($medium->discs as $disc) {
                        if (!empty($disc->id)) {
                            $discids[] = $disc->id;
                        }
                    }
                }
                $mediaResults[] = array(
                    'mediumTitle' => $medium->title ?? null,
                    'format' => $medium->format ?? null,
                    'tracks' => $cdTracks,
                    'totalPlayTime' => round($tracktotal),
                    'discids' => $discids
                );
            }
        }
        // CoverArt
        $coverArtResults = array();
        $releaseGroupcoverArtResults = array();
        if ($this->config->addCoverImages == true) {
            if (!empty($data->{'cover-art-archive'}->count)) {
                $resultTitle = $this->art->fetchCoverArt($this->mbID, false);
                if (!empty($resultTitle)) {
                    $coverArtResults = $resultTitle;
                }
            }
            // Release Group Cover Art
            if (!empty($this->releaseGroupId)) {
                $resultReleaseGroup = $this->art->fetchCoverArt($this->releaseGroupId, true);
                if (!empty($resultReleaseGroup)) {
                    $releaseGroupcoverArtResults = $resultReleaseGroup;
                }
            }
        }
        // results array
        $this->results = array(
            'id' => $this->mbID,
            'title' => $data->title ?? null,
            'artist' => $artistResults,
            'year' => isset($data->date) ? strtok($data->date, '-') : null,
            'date' => $data->date ?? null,
            'firstReleaseDate' => $data->{'release-group'}->{'first-release-date'} ?? null,
            'country' => $data->{'release-events'}[0]->area->name ?? null,
            'barcode' => $data->barcode ?? null,
            'status' => $data->status ?? null,
            'packaging' => $data->packaging ?? null,
            'primaryType' => $data->{'release-group'}->{'primary-type'} ?? null,
            'secondaryTypes' => $secondaryTypes,
            'releaseGroupId' => $data->{'release-group'}->id ?? null,
            'genres' => $genresResults,
            'releaseGroupGenres' => $releaseGroupGenresResults,
            'releaseGroupUrls' => $releaseGroupUrlsResults,
            'tags' => $tagsResults,
            'labels' => $labelsResults,
            'media' => $mediaResults,
            'relations' => $relationsResults,
            'annotation' => $data->annotation ?? null,
            'disambiguation' => $data->disambiguation ?? null,
            'coverArt' => $coverArtResults,
            'releaseGroupcoverArt' => $releaseGroupcoverArtResults
        );
        return $this->results;
    }

}
