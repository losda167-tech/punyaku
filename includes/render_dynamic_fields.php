<?php

if (!function_exists('renderDynamicFields')) {

    function renderDynamicFields($fields = [])
    {

        if (empty($fields) || !is_array($fields)) {
            return;
        }

        foreach ($fields as $field) {

            $label = isset($field['label_form'])
                ? htmlspecialchars($field['label_form'])
                : '';

            $name = isset($field['nama_placeholder'])
                ? htmlspecialchars($field['nama_placeholder'])
                : '';

            $type = isset($field['type_input'])
                ? strtolower(trim((string)$field['type_input']))
                : 'text';

            $required = isset($field['wajib_diisi']) &&
                        (int)$field['wajib_diisi'] === 1;

            $requiredAttr = $required ? 'required' : '';

            if ($type === 'email' || $type === 'tel') {
                $requiredAttr = '';
            }

            echo '<div class="form-group floating-group">';

            /*
            ========================
            SELECT
            ========================
            */
            if ($type === 'select') {

                echo '<select 
                        name="' . $name . '" 
                        id="' . $name . '" 
                        ' . $requiredAttr . '>';

                echo '<option value=""></option>';

                $optionsRaw = isset($field['select_option'])
                    ? (string)$field['select_option']
                    : '';

                $options = explode(',', $optionsRaw);

                foreach ($options as $option) {

                    $option = trim($option);

                    if ($option === '') {
                        continue;
                    }

                    echo '<option value="' . htmlspecialchars($option) . '">';
                    echo htmlspecialchars($option);
                    echo '</option>';
                }

                echo '</select>';

                echo '<label>';
                echo $label;

                if ($requiredAttr !== '') {
                    echo ' *';
                }

                echo '</label>';
            }

            /*
            ========================
            TEXTAREA
            ========================
            */
            elseif ($type === 'textarea') {

                echo '<textarea
                        name="' . $name . '"
                        id="' . $name . '"
                        placeholder=" "
                        ' . $requiredAttr . '></textarea>';

                echo '<label>';
                echo $label;

                if ($requiredAttr !== '') {
                    echo ' *';
                }

                echo '</label>';
            }

            /*
            ========================
            INPUT
            ========================
            */
            else {

                echo '<input
                        type="' . $type . '"
                        name="' . $name . '"
                        id="' . $name . '"
                        placeholder=" "
                        ' . $requiredAttr;

                /*
                ========================
                NIK KHUSUS
                ========================
                */
                if ($name === 'nik' || $name === 'nik_pasangan') {

                    echo ' maxlength="16" inputmode="numeric" ';
                }

                echo '>';

                echo '<label>';
                echo $label;

                if ($requiredAttr !== '') {
                    echo ' *';
                }

                echo '</label>';
            }

            echo '</div>';
        }
    }
}
?>