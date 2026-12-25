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

    /**
     * Finds who is in the photo among all enrolled employees.
     * @param array $probe descriptor of the live photo
     * @param EmployeeFaceProfile[] $profiles
     * @param float $threshold maximum distance that counts as a match
     * @param float $margin required gap between the best employee and the next closest employee
     * @return array keys: employee_id (null when nobody matched), distance, runner_up_distance, reason (matched | no_match | ambiguous | no_profiles)
     */
    public static function identify(array $probe, array $profiles, $threshold, $margin) {
        $best = array('employee_id' => null, 'distance' => null);
        $runnerUp = null;

        foreach ($profiles as $profile) {
            $distance = self::bestDistance($probe, $profile->getDescriptorList());
            if ($distance === null) {
                continue;
            }
            if ($best['distance'] === null || $distance < $best['distance']) {
                if ($best['distance'] !== null) {
                    $runnerUp = $best['distance'];
                }
                $best = array('employee_id' => (int) $profile->employee_id, 'distance' => $distance);
            } elseif ($runnerUp === null || $distance < $runnerUp) {
                $runnerUp = $distance;
            }
        }

        $result = array('employee_id' => null, 'distance' => $best['distance'], 'runner_up_distance' => $runnerUp);
        if ($best['distance'] === null) {
            $result['reason'] = 'no_profiles';
        } elseif ($best['distance'] > $threshold) {
            $result['reason'] = 'no_match';
        } elseif ($runnerUp !== null && $runnerUp - $best['distance'] < $margin) {
            $result['reason'] = 'ambiguous';
        } else {
            $result['reason'] = 'matched';
            $result['employee_id'] = $best['employee_id'];
        }

        return $result;
    }

}
