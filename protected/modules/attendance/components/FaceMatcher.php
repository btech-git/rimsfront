<?php

/**
 * Validates face descriptors produced in the browser by face-api.js and compares them.
 * Comparison runs on the server so the client cannot simply report "matched".
 */
class FaceMatcher {

    const DESCRIPTOR_LENGTH = 128;

    /**
     * Parses and validates one descriptor (JSON string or array).
     * @param mixed $value
     * @return array|null list of 128 floats, or null when invalid.
     */
    public static function parseDescriptor($value) {
        if (is_string($value)) {
            $value = json_decode($value, true);
        }

        if (!is_array($value) || count($value) !== self::DESCRIPTOR_LENGTH) {
            return null;
        }

        $descriptor = array();
        foreach (array_values($value) as $number) {
            if (!is_numeric($number)) {
                return null;
            }
            $float = (float) $number;
            if (is_nan($float) || is_infinite($float) || abs($float) > 10) {
                return null;
            }
            $descriptor[] = $float;
        }

        return $descriptor;
    }

    /**
     * @param array $a
     * @param array $b
     * @return float Euclidean distance.
     */
    public static function distance(array $a, array $b) {
        $sum = 0.0;
        for ($i = 0; $i < self::DESCRIPTOR_LENGTH; $i++) {
            $diff = $a[$i] - $b[$i];
            $sum += $diff * $diff;
        }

        return sqrt($sum);
    }

    /**
     * @param array $probe descriptor of the live photo
     * @param array $references enrolled descriptors
     * @return float|null smallest distance, or null when there are no references.
     */
    public static function bestDistance(array $probe, array $references) {
        $best = null;
        foreach ($references as $reference) {
            $distance = self::distance($probe, $reference);
            if ($best === null || $distance < $best) {
                $best = $distance;
            }
        }

        return $best;
    }

}
