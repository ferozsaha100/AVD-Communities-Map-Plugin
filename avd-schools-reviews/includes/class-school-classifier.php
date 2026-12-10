<?php
/**
 * AVDSR_School_Classifier
 *
 * Classifies Google Places "school" results into genuine K-12 academic schools,
 * filtering out non-academic institutions (swim/dance/driving/music schools,
 * universities, tutoring centers, etc.) and inferring public vs private +
 * grade level (elementary / middle / high).
 *
 * Used by the Educational Schools widget.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'AVDSR_School_Classifier' ) ) {

class AVDSR_School_Classifier {

    /**
     * Disqualifying name keywords — if a school's name matches ANY of these,
     * it is NOT a K-12 academic school and gets excluded.
     */
    const EXCLUDE_KEYWORDS = array(
        // Aquatic / sports
        'swim', 'swimming', 'scuba', 'diving', 'dive ', 'tennis', 'golf',
        'gymnastic', 'gymnastics', 'martial art', 'karate', 'taekwondo', 'judo',
        'jiu-jitsu', 'jiu jitsu', 'kung fu', 'boxing', 'wrestling', 'cheer',
        'skating', 'skate', 'ski school', 'surf', 'equestrian', 'riding school',
        'soccer', 'baseball', 'basketball', 'volleyball', 'hockey', 'athletic',
        'sports academy', 'sport academy', 'fitness',
        // Arts / hobby
        'dance', 'ballet', 'music school', 'school of music', 'school of dance',
        'school of art', 'art school', 'guitar', 'piano', 'violin', 'drama school',
        'acting', 'theater school', 'theatre school', 'modeling', 'model school',
        'culinary', 'cooking school', 'flight school', 'aviation',
        // Driving / trade / vocational
        'driving', 'driver', 'traffic school', 'truck driving', 'cdl',
        'trade school', 'vocational', 'technical institute', 'technical college',
        'career', 'beauty', 'cosmetology', 'barber', 'nail', 'esthetic',
        'massage school', 'real estate school', 'bartending', 'welding',
        'mechanic', 'automotive', 'hvac', 'nursing school', 'medical assistant',
        // Language / test prep / tutoring / adult
        'language school', 'school of language', 'esl', 'tutoring', 'tutor',
        'learning center', 'learning centre', 'test prep', 'kumon', 'sylvan',
        'mathnasium', 'adult education', 'adult school', 'ged',
        'continuing education', 'community education',
        // Higher ed
        'university', 'college', 'seminary', 'graduate school', 'law school',
        'business school', 'polytechnic', 'institute of technology',
        // Early childhood (not K-12) — daycare-style
        'daycare', 'day care', 'childcare', 'child care', 'nursery',
        'kindercare', 'goddard', 'primrose school', 'la petite',
        // Misc non-academic
        'sunday school', 'bible school', 'vacation bible', 'driving range',
        'obedience', 'dog training', 'yoga', 'pilates', 'coding bootcamp',
        'bootcamp', 'flight academy',
    );

    /**
     * Positive Google Place types that indicate a real school.
     */
    const SCHOOL_TYPES = array( 'primary_school', 'secondary_school', 'school' );

    /**
     * Disqualifying Google Place types — presence of these strongly suggests
     * a non-K12 institution.
     */
    const EXCLUDE_TYPES = array(
        'university', 'gym', 'health', 'spa', 'store', 'lodging',
        'amusement_park', 'stadium', 'night_club', 'bar', 'restaurant',
    );

    /**
     * Private-school name signals.
     */
    const PRIVATE_KEYWORDS = array(
        'catholic', 'christian', 'lutheran', 'baptist', 'methodist',
        'presbyterian', 'episcopal', 'adventist', 'seventh-day', 'seventh day',
        'islamic', 'muslim', 'hebrew', 'jewish', 'yeshiva', 'torah',
        'saint ', 'st. ', 'st ', 'holy ', 'sacred heart', 'our lady',
        'academy', 'preparatory', ' prep', 'day school', 'montessori',
        'friends school', 'waldorf', 'country day', 'private',
        'diocese', 'parochial', 'archdiocese', 'trinity', 'grace ',
        'covenant', 'faith ', 'calvary', 'immaculate', 'blessed',
    );

    /**
     * Public-school name signals.
     */
    const PUBLIC_KEYWORDS = array(
        'isd', 'unified', 'public school', 'school district', 'usd ',
        'community school', 'charter', 'magnet',
    );

    /**
     * Main classifier. Given a raw school array (as produced by
     * AVDSR_Schools_Shortcode::get_schools), returns either:
     *   - an enriched array with 'grade_level', 'sector', 'filter_key', etc.
     *   - or NULL if the place should be excluded (not a K-12 academic school).
     *
     * @param array $school      Raw school data (name, types, address, rating...)
     * @param bool  $use_nces    Whether to cross-check ambiguous cases with NCES
     * @param string $ambiguous  What to do with unclassifiable sector: 'public'|'all_only'|'exclude'
     * @return array|null
     */
    public static function classify( $school, $use_nces = false, $ambiguous = 'public' ) {
        $name  = $school['name']  ?? '';
        $types = $school['types'] ?? array();
        $n     = strtolower( $name );

        // ── STEP 1: Hard exclude by name keyword ──
        foreach ( self::EXCLUDE_KEYWORDS as $kw ) {
            if ( strpos( $n, $kw ) !== false ) {
                return null; // Not a K-12 academic school
            }
        }

        // ── STEP 2: Hard exclude by disqualifying Google type ──
        foreach ( self::EXCLUDE_TYPES as $bad_type ) {
            if ( in_array( $bad_type, $types, true ) ) {
                return null;
            }
        }

        // ── STEP 3: Must have at least one positive school signal ──
        $has_school_type = false;
        foreach ( self::SCHOOL_TYPES as $t ) {
            if ( in_array( $t, $types, true ) ) { $has_school_type = true; break; }
        }
        // Name-based positive signal as fallback
        $has_school_name = (bool) preg_match(
            '/\b(elementary|primary|middle|junior high|high school|senior high|grammar school|k-?8|k-?12|k-?5|k-?6)\b/i',
            $name
        );
        if ( ! $has_school_type && ! $has_school_name ) {
            return null; // No credible signal this is a K-12 school
        }

        // ── STEP 4: Determine grade level ──
        $grade = self::grade_level( $name, $types );
        // If we can't determine any grade AND name doesn't say "school", exclude
        if ( $grade === 'unknown' && ! $has_school_name && ! $has_school_type ) {
            return null;
        }

        // ── STEP 5: Determine sector (public/private) ──
        $sector = self::sector( $name, $use_nces ? $school : null );

        // Handle ambiguous sector per policy
        if ( $sector === 'unknown' ) {
            if ( $ambiguous === 'exclude' ) return null;
            if ( $ambiguous === 'all_only' ) {
                $sector = 'unknown'; // stays only in "All" tab
            } else {
                $sector = 'public'; // default policy
            }
        }

        // ── STEP 6: Build filter key (sector + grade) ──
        // e.g. "public_elementary", "private_high"
        // If EITHER sector or grade is unknown, the school can't map to one of the
        // 6 specific tabs — it shows under "All" only (never lost, never orphaned).
        $filter_key = ( $sector === 'unknown' || $grade === 'unknown' )
            ? 'all_only'
            : $sector . '_' . $grade;

        // Enrich and return
        $school['grade_level'] = $grade;                 // elementary|middle|high
        $school['sector']      = $sector;                // public|private|unknown
        $school['filter_key']  = $filter_key;            // public_elementary...
        $school['grade_label'] = self::grade_label( $grade );
        $school['sector_label']= ucfirst( $sector === 'unknown' ? 'School' : $sector );
        $school['type_label']  = self::type_label( $sector, $grade );

        return $school;
    }

    /**
     * Determine grade level bucket: elementary | middle | high | unknown
     */
    public static function grade_level( $name, $types ) {
        $n = strtolower( $name );

        // High school signals
        if ( preg_match( '/\b(high school|senior high|sr high|9-?12|9th|high sch)\b/i', $n ) ) {
            return 'high';
        }
        // Middle school signals
        if ( preg_match( '/\b(middle school|middle sch|junior high|jr high|jr\.? high|intermediate|6-?8|7-?8)\b/i', $n ) ) {
            return 'middle';
        }
        // Elementary signals
        if ( preg_match( '/\b(elementary|primary|grammar school|grade school|k-?5|k-?6|kindergarten)\b/i', $n ) ) {
            return 'elementary';
        }
        // K-8 / K-12 combined — bucket by the lowest grade served (elementary)
        if ( preg_match( '/\bk-?8\b/i', $n ) )  return 'elementary';
        if ( preg_match( '/\bk-?12\b/i', $n ) ) return 'elementary';

        // Google type fallback
        if ( in_array( 'secondary_school', $types, true ) ) return 'high';
        if ( in_array( 'primary_school',   $types, true ) ) return 'elementary';

        return 'unknown';
    }

    /**
     * Determine sector: public | private | unknown
     */
    public static function sector( $name, $nces_school = null ) {
        $n = strtolower( ' ' . $name . ' ' );

        // Private signals (checked first — very distinctive)
        foreach ( self::PRIVATE_KEYWORDS as $kw ) {
            if ( strpos( $n, $kw ) !== false ) {
                return 'private';
            }
        }

        // Public signals
        foreach ( self::PUBLIC_KEYWORDS as $kw ) {
            if ( strpos( $n, $kw ) !== false ) {
                return 'public';
            }
        }

        // NCES cross-check for ambiguous cases (if enabled + data passed)
        if ( $nces_school ) {
            $nces_sector = self::nces_sector_lookup( $nces_school );
            if ( $nces_sector ) return $nces_sector;
        }

        // A plain "[Name] School" / "[Name] Elementary School" with no religious
        // or prep markers is *most likely* public.
        if ( preg_match( '/\b(elementary|middle|high|primary|secondary)\b/i', $name ) ) {
            return 'public';
        }

        return 'unknown';
    }

    /**
     * Attempt to determine sector via NCES data.
     * NCES public school API only lists public schools — a hit means public.
     * (Private school NCES coverage is separate + weaker, so absence ≠ private.)
     */
    private static function nces_sector_lookup( $school ) {
        // Only run if the schools shortcode NCES fetcher is available
        if ( ! class_exists( 'AVDSR_Schools_Shortcode' ) ) return null;
        if ( ! method_exists( 'AVDSR_Schools_Shortcode', 'nces_public_match' ) ) return null;

        $name    = $school['name']    ?? '';
        $address = $school['address'] ?? '';

        $cache_key = 'avdsr_ncessec_' . md5( $name . $address );
        $cached    = get_transient( $cache_key );
        if ( $cached !== false ) return $cached ?: null;

        $is_public = AVDSR_Schools_Shortcode::nces_public_match( $name, $address );
        $result    = $is_public ? 'public' : '';

        set_transient( $cache_key, $result, DAY_IN_SECONDS );
        return $result ?: null;
    }

    /**
     * Human-readable grade label.
     */
    public static function grade_label( $grade ) {
        switch ( $grade ) {
            case 'elementary': return 'K-5';
            case 'middle':     return '6-8';
            case 'high':       return '9-12';
            default:           return 'K-12';
        }
    }

    /**
     * Combined type label e.g. "Public Elementary".
     */
    public static function type_label( $sector, $grade ) {
        $sec = ( $sector === 'unknown' ) ? '' : ucfirst( $sector ) . ' ';
        $g   = array(
            'elementary' => 'Elementary',
            'middle'     => 'Middle',
            'high'       => 'High',
        );
        $grade_word = $g[ $grade ] ?? 'School';
        return trim( $sec . $grade_word );
    }

    /**
     * The 6 filter categories + All, in display order.
     * Returns slug => label.
     */
    public static function filter_categories() {
        return array(
            'all'                => 'All Schools',
            'public_elementary'  => 'Public Elementary',
            'private_elementary' => 'Private Elementary',
            'public_middle'      => 'Public Middle',
            'private_middle'     => 'Private Middle',
            'public_high'        => 'Public High',
            'private_high'       => 'Private High',
        );
    }
}

} // end class_exists
