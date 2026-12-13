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

class TitleSearch extends MdbBase
{

protected array $results = array();

    /**
     * Search for titles matching input search querys
     * @param string $title input cd title
     * @param string $artist input cd artist
     * @param string $barcode input cd barcode
     * @param string $discid input discid from disc
     * @param string $catno input catalog number from disc cover
     * @param string $format input format to override default config format
     * @note if barcode, discid or catno is provided text inputs are ignored
     * @note artist and/or title can be used together or separate.
     * @return array
     */
    public function search(
        string $title = '',
        string $artist = '',
        string $barcode = '',
        string $discid = '',
        string $catno = '',
        string $format = ''
    ): array
    {
        // check input parameters
        $urlSuffix = $this->checkInput($title, $artist, $barcode, $discid, $catno);
        if (empty($urlSuffix)) {
            return $this->results;
        }
        if (!empty($discid)) {
            $data = $this->api->doDiscidSearch($urlSuffix);
        } else {
            $data = $this->api->doSearch($urlSuffix, $format);
        }
        if (
            empty($data)
            || empty($data->releases)
        ) {
            return $this->results;
        }
        foreach ($data->releases as $value) {
            $labelCodes = array();
            $labels = array();
            if (!empty($value->{'label-info'})) {
                foreach ($value->{'label-info'} as $labelCode) {
                    //catalognumbers
                    if (!empty($labelCode->{'catalog-number'})) {
                        $labelCodes[] = $labelCode->{'catalog-number'};
                    }
                    //labels
                    if (!empty($labelCode->label)) {
                        $labels[] = array(
                            'id' => $labelCode->label->id ?? null,
                            'name' => $labelCode->label->name ?? null
                        );
                    }
                }
            }
            // secondary types
            $secTypes = array();
            if (!empty($value->{'release-group'}->{'secondary-types'})) {
                foreach ($value->{'release-group'}->{'secondary-types'} as $secType) {
                    if (!empty($secType)) {
                        $secTypes[] = $secType;
                    }
                }
            }
            // trackCount
            $trackCount = null;
            if (!empty($value->{'track-count'})) {
                $trackCount = $value->{'track-count'};
            } elseif (!empty($value->media[0]->{'track-count'})) {
                $trackCount = $value->media[0]->{'track-count'};
            }
            $this->results[] = array(
                'id' => $value->id ?? null,
                'title' => $value->title ?? null,
                'artist' => $value->{'artist-credit'}[0]->name ?? null,
                'format' => $value->media[0]->format ?? null,
                'trackCount' => $trackCount,
                'countryCode' => $value->country ?? null,
                'date' => $value->date ?? null,
                'label' => $labels,
                'catalogNumber' => $labelCodes,
                'barcode' => $value->barcode ?? null,
                'primaryType' => $value->{'release-group'}->{'primary-type'} ?? null,
                'secondaryType' => $secTypes,
                'status' => $value->status ?? null
            );
        }
        return $this->results;
    }

    /**
     * Check search input parameters
     * @param string $title input cd title
     * @param string $artist input cd artist
     * @param string $barcode input cd barcode
     * @param string $discid input cd discid
     * @param string $catno input catalog number from disc cover
     * @return string|false
     */
    protected function checkInput(
        string $title,
        string $artist,
        string $barcode,
        string $discid,
        string $catno
    ): string|false
    {
        $title = trim($title);
        $artist = trim($artist);
        $barcode = preg_replace('/\s+/', '', $barcode);
        $discid = trim($discid);
        $catno = preg_replace('/\s+/', '', $catno);
        if (!empty($discid)) {
            return $discid;
        } elseif (!empty($catno)) {
            return '?query=catno:' . $catno;
        } elseif (
            !empty($barcode)
            && $this->isValidBarcode($barcode) == true
        ) {
            return '?query=barcode:' . $barcode;
        } elseif (
            !empty($title)
            && empty($artist)
        ) {
            return '?query=release:' . rawurlencode($title);
        } elseif (
            empty($title)
            && !empty($artist)
        ) {
            return '?query=artist:' . rawurlencode($artist);
        } elseif (
            !empty($title)
            && !empty($artist)
        ) {
            return '?query=release:' . rawurlencode($title) . '%20AND%20artist:' . rawurlencode($artist);
        } else {
            return false;
        }
    }


    /**
     * Check if $barcode is valid in terms of digits only and specific length
     * @param string $barcode
     * @return bool
     */
    protected function isValidBarcode(string $barcode): bool
    {
        //checks validity of: GTIN-8, GTIN-12, GTIN-13, GTIN-14, GSIN, SSCC
        //we accept only digits
        if (!preg_match("/^[0-9]+$/", $barcode)) {
            return false;
        }
        //check valid lengths:
        $l = strlen($barcode);
        if(!in_array($l, [8,12,13,14,17,18])) {
            return false;
        } else {
            return true;
        }
    }

}
