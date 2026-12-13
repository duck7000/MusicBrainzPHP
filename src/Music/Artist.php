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
 * Artist info on musicBrainz API
 * @author ed (github user: duck7000)
 */
class Artist extends MdbBase
{

    protected array $results = array();

    /**
     * @param string $id musicBrainz artist id
     * @param Config $config OPTIONAL override default config
     * @param CacheInterface $cache OPTIONAL override the default cache with any PSR-16 cache.
     */
    public function __construct(string $id, ?Config $config = null, ?LoggerInterface $logger = null, ?CacheInterface $cache = null)
    {
        parent::__construct($config, $logger, $cache);
        $this->setArtistId($id);
    }

    /**
     * Fetch all info from artist (Bio)
     * @return array
     *      [name]              string AC/DC
     *      [id]                string 66c662b6-6e2f-4930-8610-912e24c63ed1
     *      [type]              string Group
     *      [gender]            string
     *      [country]           string Australia
     *      [disambiguation]    string Australian hard rock band
     *      [lifeSpan]  array()
     *          [begin]     string 1973-11
     *          [end]       string
     *          [ended]     bool (true if artist/group is ended/died)
     *      [area]  array()
     *          [id]        string f61848ab-0ba0-4534-8b71-d9c7c03e854c
     *          [name]      string Salford
     *      [areaBegin]  array()
     *          [id]    string f61848ab-0ba0-4534-8b71-d9c7c03e854c
     *          [name]  string Salford
     *      [areaEnd]  array()
     *          [id]    string f61848ab-0ba0-4534-8b71-d9c7c03e854c
     *          [name]  string Salford
     *      [aliases]  array()
     *          [name]      string Manson Marilyn
     *          [type]      string Search hint
     *          [begin]     string
     *          [end]       string
     *          [locale]    string
     */
    public function fetchArtistBio(): array
    {
        // Data request
        $Artistdata = $this->api->doArtistBioLookup($this->arID);
        if (empty($Artistdata)) {
            return $this->results;
        }
        // Life span
        $bioLifeSpanResults = array();
        if (!empty($Artistdata->{'life-span'})) {
            $bioLifeSpanResults = array(
                'begin' => $Artistdata->{'life-span'}->begin ?? null,
                'end' => $Artistdata->{'life-span'}->end ?? null,
                'ended' => $Artistdata->{'life-span'}->ended ?? false
            );
        }
        // Aliases
        $bioAliasesResults = array();
        if (!empty($Artistdata->aliases)) {
            foreach ($Artistdata->aliases as $alias) {
                $bioAliasesResults[] = array(
                    'name' => $alias->name ?? null,
                    'type' => $alias->type ?? null,
                    'begin' => $alias->begin ?? null,
                    'end' => $alias->end ?? null,
                    'locale' => $alias->locale ?? null
                );
            }
        }
        // Area
        $bioAreaResults = array();
        if (!empty($Artistdata->area)) {
            $bioAreaResults = array(
                'id' => $Artistdata->area->id ?? null,
                'name' => $Artistdata->area->name ?? null
            );
        }
        // Begin area
        $bioAreaBeginResults = array();
        if (!empty($Artistdata->{'begin-area'})) {
            $bioAreaBeginResults = array(
                'id' => $Artistdata->{'begin-area'}->id ?? null,
                'name' => $Artistdata->{'begin-area'}->name ?? null
            );
        }
        // End area
        $bioAreaEndResults = array();
        if (!empty($Artistdata->{'end-area'})) {
            $bioAreaEndResults = array(
                'id' => $Artistdata->{'end-area'}->id ?? null,
                'name' => $Artistdata->{'end-area'}->name ?? null
            );
        }
        // results array
        $this->results = array(
            'name' => $Artistdata->name ?? null,
            'id' => $Artistdata->id ?? null,
            'type' => $Artistdata->type ?? null,
            'gender' => $Artistdata->gender ?? null,
            'disambiguation' => $Artistdata->disambiguation ?? null,
            'lifeSpan' => $bioLifeSpanResults,
            'area' => $bioAreaResults,
            'areaBegin' => $bioAreaBeginResults,
            'areaEnd' => $bioAreaEndResults,
            'aliases' => $bioAliasesResults
        );
        return $this->results;
    }

}
