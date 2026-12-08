<?php
/**
 * Class Form: menyimpan definisi field dan menghasilkan elemen HTML.
 * Nilai, atribut, dan label di-escape untuk mengurangi risiko XSS.
 */
class Form
{
    private array $fields = [];
    private string $action;
    private string $submit;
    private array $values;

    public function __construct(string $action = "", string $submit = "Submit Form", array $values = [])
    {
        $this->action = $action;
        $this->submit = $submit;
        $this->values = $values;
    }

    public function addField(string $name, string $label, string $type = "text", array $options = [], bool $required = false, string $default = ""): void
    {
        $allowed = ["text", "email", "password", "date", "textarea", "select", "radio", "checkbox"];
        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }
        $this->fields[] = compact("name", "label", "type", "options", "required", "default");
    }

    private function e($value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm(): void
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $value = $this->values[$field["name"]] ?? $field["default"];
            echo '<div class="form-group"><label for="' . $name . '">' . $this->e($field["label"]) . '</label>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea id="' . $name . '" name="' . $name . '" rows="5"' .
                        ($field["required"] ? " required" : "") . '>' . $this->e($value) . '</textarea>';
                    break;
                case "select":
                    echo '<select id="' . $name . '" name="' . $name . '"' .
                        ($field["required"] ? " required" : "") . '>';
                    foreach ($field["options"] as $v => $label) {
                        $selected = ((string)$value === (string)$v) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $selected . '>' . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $checked = ((string)$value === (string)$v) ? " checked" : "";
                        echo '<label class="choice"><input type="radio" name="' . $name . '" value="' . $this->e($v) . '"' . $checked .
                            ($field["required"] ? " required" : "") . '> ' . $this->e($label) . '</label>';
                    }
                    break;
                case "checkbox":
                    $selectedValues = is_array($value) ? $value : [];
                    foreach ($field["options"] as $v => $label) {
                        $checked = in_array((string)$v, array_map("strval", $selectedValues), true) ? " checked" : "";
                        echo '<label class="choice"><input type="checkbox" name="' . $name . '[]" value="' . $this->e($v) . '"' . $checked . '> ' . $this->e($label) . '</label>';
                    }
                    break;
                default:
                    $type = $this->e($field["type"]);
                    echo '<input id="' . $name . '" type="' . $type . '" name="' . $name . '" value="' . $this->e($value) . '"' .
                        ($field["required"] ? " required" : "") . '>';
            }
            echo '</div>';
        }
        echo '<button class="btn" type="submit">' . $this->e($this->submit) . '</button></form>';
    }
}
