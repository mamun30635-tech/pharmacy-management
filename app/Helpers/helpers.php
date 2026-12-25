<?php

if (!function_exists('bn_num')) {
    /**
     * Convert English numbers to Bengali numbers.
     */
    function bn_num($number)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $bn = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
        return str_replace($en, $bn, $number);
    }
}

if (!function_exists('locale_num')) {
    /**
     * Convert numbers based on the current locale.
     */
    function locale_num($number)
    {
        if (app()->getLocale() == 'bn') {
            return bn_num($number);
        }
        return $number;
    }
}

if (!function_exists('dynamic_name')) {
    /**
     * Get name based on locale with fallback.
     */
    function dynamic_name($model, $field = 'name')
    {
        $locale = app()->getLocale();
        $localizedField = $field . '_' . $locale;
        
        if (isset($model->$localizedField) && !empty($model->$localizedField)) {
            return $model->$localizedField;
        }
        
        // Fallback to name or other language
        if (isset($model->$field)) {
            return $model->$field;
        }

        $otherLocale = ($locale == 'bn' ? 'en' : 'bn');
        $otherField = $field . '_' . $otherLocale;
        
        return $model->$otherField ?? '-';
    }
}
