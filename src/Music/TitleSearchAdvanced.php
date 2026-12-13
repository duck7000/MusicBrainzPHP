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

class TitleSearchAdvanced extends MdbBase
{

    protected array $searchArtistResults = array();
    protected array $fetchReleaseGroupsResults = array();
    protected array $fetchReleaseGroupsVariousResults = array();
    protected array $releaseGroupReleasesResults = array();

    /**
     * Search only in artist category/entity of musicBrainz! This is different from the normal search for artist
     * @param string $artist input artist name
     * @return array
     */
    public function searchArtist(string $artist = ''): array
    {
        $results = array();
        if (empty($artist)) {
            return $results;
        }
        $urlSuffix = '?query=artist:' . rawurlencode($artist);
        // data request
        $data = $this->api->doArtistSearch($urlSuffix);
        if (
            empty($data)
            || empty($data->artists)
        ) {
            return $this->searchArtistResults;
        }
        foreach ($data->artists as $value) {
            $this->searchArtistResults[] = array(
                'id' => $value->id ?? null,
                'name' => $value->name ?? null,
                'area' => $value->area->name ?? null,
                'description' => $value->disambiguation ?? null,
                'type' => $value->type ?? null
            );
        }
        return $this->searchArtistResults;
    }

    /**
     * Search for all releasegroups from specific artistId
     * @param string $artistId
     * @param string $type Include only this type in search
     * @param string $sortOrder ASC or DESC, Default: ASC
     * values for $type:
     *      album       (only studio albums with primarytype album)
     *      discography (musicBrainz website defaults are included, Singles are excluded)
     *      all         (all releasegroups)
     * @return array
     *      [0] array()
     *          [id]                    string 2b81e645-4586-4456-843a-9bc19a217470
     *          [title]                 string High Voltage
     *          [artist]                string AC/DC
     *          [date]                  string 1975-02-17
     *          [totalReleasesCount]    int 8
     *          [primaryType]           string Album
     *          [secondaryType] array()
     *              [0] string Live
     */
    public function fetchReleaseGroups(string $artistId, string $type = "discography", string $sortOrder = 'ASC'): array
    {
        // Data request
        $data = $this->api->doReleaseGroupSearch($artistId, $type);
        if (empty($data)) {
            return $this->fetchReleaseGroupsResults;
        }
        foreach ($data as $releaseGroup) {
            if (
                !empty($releaseGroup->{'secondary-types'})
                && $type == "album"
            ) {
                continue;
            }
            if (
                $releaseGroup->{'primary-type'} == 'Single'
                && $type == "discography"
            ) {
                continue;
            }
            // Secondary Types
            $secTypes = array();
            if (!empty($releaseGroup->{'secondary-types'})) {
                foreach ($releaseGroup->{'secondary-types'} as $secType) {
                    if (!empty($secType)) {
                        $secTypes[] = $secType;
                    }
                }
            }
            $this->fetchReleaseGroupsResults[] = array(
                'id' => $releaseGroup->id ?? null,
                'title' => $releaseGroup->title ?? null,
                'artist' => $releaseGroup->{'artist-credit'}[0]->name ?? null,
                'date' => $releaseGroup->{'first-release-date'} ?? null,
                'primaryType' => $releaseGroup->{'primary-type'} ?? null,
                'secondaryType' => $secTypes
            );
        }
        return $this->sortByDate($this->fetchReleaseGroupsResults, $sortOrder);
    }

    /**
     * Search for all Various Artists releasegroups of specific artistId
     * @param string $artistId
     * @param string $sortOrder ASC or DESC, Default: ASC
     * @return array
     *      [0] array()
     *          [id]    string 2b81e645-4586-4456-843a-9bc19a217470
     *          [title] string High Voltage
     *          [date]  string 1975-02-17
     */
    public function fetchReleaseGroupsVarious(string $artistId, string $sortOrder = 'ASC'): array
    {
        // Data request
        $data = $this->api->doReleaseGroupReleasesVarious($artistId);
        if (
            empty($data)
            || empty($data->releases)
        ) {
            return $this->fetchReleaseGroupsVariousResults;
        }
        foreach ($data->releases as $releaseGroup) {
            $this->fetchReleaseGroupsVariousResults[] = array(
                'id' => $releaseGroup->id ?? null,
                'title' => $releaseGroup->title ?? null,
                'date' => $releaseGroup->date ?? null
            );
        }
        return $this->sortByDate($this->fetchReleaseGroupsVariousResults, $sortOrder);
    }

    /**
     * Fetch all releases from specific releaseGroupId
     * @param string $relGroupId releaseGroup id found with fetchReleaseGroups()
     * @param string $sortOrder ASC or DESC, Default: ASC
     * @return array
     *      [0] array()
     *          [id]            string ddee5911-8a13-41e6-88db-6534a5f4fc46
     *          [title]         string High Voltage
     *          [artist]        string AC/DC
     *          [date]          string 1975-02-17
     *          [status]        string Official
     *          [barcode]       int
     *          [countryCode]   string AU
     *          [labels] array()
     *              [0] array()
     *                  [name]      string Albert Productions
     *                  [id]        string ff70518a-f935-4b34-9f04-c099c644554b
     *                  [catalog]   string APLP-009
     *          [media] array()
     *              [0] array()
     *                  [format]     string 12" Vinyl
     *                  [trackCount] string 8
     */
    public function releaseGroupReleases(string $relGroupId, string $sortOrder = 'ASC'): array
    {
        // Data request
        $data = $this->api->doReleaseGroupReleases($relGroupId);
        if (empty($data)) {
            return $this->releaseGroupReleasesResults;
        }
        foreach ($data as $release) {
            // Labels
            $labels = array();
            if (!empty($release->{'label-info'})) {
                foreach ($release->{'label-info'} as $label) {
                    $labels[] = array(
                        'name' => $label->label->name ?? null,
                        'id' => $label->label->id ?? null,
                        'catalog' => $label->{'catalog-number'} ?? null
                    );
                }
            }
            // Media
            $media = array();
            if (!empty($release->media)) {
                foreach ($release->media as $medium) {
                    $format = $medium->format ?? null;
                    $trackCount = $medium->{'track-count'} ?? null;
                    $media[] = array(
                        'format' => $medium->format ?? null,
                        'trackCount' => $medium->{'track-count'} ?? null
                    );
                }
            }
            $this->releaseGroupReleasesResults[] = array(
                'id' => $release->id ?? null,
                'title' => $release->title ?? null,
                'artist' => $release->{'artist-credit'}[0]->name ?? null,
                'date' => $release->date ?? null,
                'status' => $release->status ?? null,
                'barcode' => $release->barcode ?? null,
                'countryCode' => $release->country ?? null,
                'labels' => $labels,
                'media' => $media
            );
        }
        return $this->sortByDate($this->releaseGroupReleasesResults, $sortOrder);
    }

    /**
     * Sort $results array by date
     * @param array $array to sorted array
     * @param string $sortOrder ASC or DESC
     * @return array
     */
    protected function sortByDate(array $array, string $sortOrder): array
    {
        if ($sortOrder == 'DESC') {
            // sort array by date
            usort($array, function($a, $b) {
                $ad = $a['date'];
                $bd = $b['date'];

                if ($ad == $bd) {
                return 0;
                }
                return $ad > $bd ? -1 : 1;
            });
        } else {
            // sort array by date
            usort($array, function($a, $b) {
                $ad = $a['date'];
                $bd = $b['date'];
                if ($ad == $bd) {
                return 0;
                }
                return $ad < $bd ? -1 : 1;
            });
        }
        return $array;
    }

}
