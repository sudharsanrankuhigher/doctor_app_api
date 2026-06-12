<?php

namespace App\Services;

class VitalAnalyzer
{
    public static function analyze($vital)
    {
        if (!$vital) {
            return [
                'status' => 'No Data',
                'message' => 'No vitals data available',
                'details' => []
            ];
        }

        if (
            $vital->heart_rate > 120 ||
            $vital->sys >= 185 || $vital->dia >= 105 ||
            $vital->respiratory_rate > 25 ||
            $vital->spo2 < 92 ||
            $vital->sugar > 400
        ) {
            return [
                'status' => 'Emergency',
                'message' => 'Your vital signs indicate a potential medical emergency. Please seek immediate medical attention or contact your doctor right away.',
                'details' => [
                    'heart_rate' => 'Your heart rate is dangerously high.',
                    'blood_pressure' => 'Your blood pressure is critically high.',
                    'respiratory_rate' => 'Your breathing rate is very high and may indicate distress.',
                    'spo2' => 'Your oxygen level is low and requires urgent attention.',
                    'sugar' => 'Your blood sugar level is extremely high and may require emergency care.'
                ]
            ];
        }

        if (
            $vital->heart_rate > 100 ||
            $vital->sys > 140 || $vital->dia > 90 ||
            $vital->respiratory_rate > 20 ||   ($vital->spo2 >= 92 && $vital->spo2 <= 94) ||
         ($vital->sugar >= 200 && $vital->sugar <= 399)
        ) {
            return [
                'status' => 'High',
                'message' => 'Some of your vital signs are slightly higher than normal. Please monitor your health and consider consulting a doctor if the condition continues.',
                 'details' => [
                    'heart_rate' => 'Your heart rate is slightly elevated.',
                    'blood_pressure' => 'Your blood pressure is higher than the normal range.',
                    'respiratory_rate' => 'Your breathing rate is increased.',
                    'spo2' => 'Your oxygen level is still within a safe range.',
                    'sugar' => 'Your blood sugar level is within the normal limit but should be monitored.'
                ]
            ];
        }

        return [
            'status' => 'Normal',
            'message' => 'Your vital signs are within the normal range. Continue maintaining a healthy lifestyle and monitor: your health regularly.',
             'details' => [
                'heart_rate' => 'Your heart rate is within the healthy range.',
                'blood_pressure' => 'Your blood pressure looks normal.',
                'respiratory_rate' => 'Your breathing rate is normal.',
                'spo2' => 'Your oxygen saturation level is good.',
                'sugar' => 'Your blood sugar level is within the acceptable range.'
            ]
        ];
    }
}
