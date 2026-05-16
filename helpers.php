<?php 

function basePath($path = '') {
    return __DIR__ . '/' . $path;
}

function loadView($name, $data = []) {
    extract($data);
    require basePath("App/Views/{$name}.view.php");
}

function loadPartial($name) {
    $partialPath = basePath("App/Views/Partials/{$name}.php");

    if (file_exists($partialPath)) {
        require $partialPath;
    } else {
        echo "Partial '{$name}' not found.";
    }
}

function formatSalary($salary) {
    return '$' . number_format($salary);
}