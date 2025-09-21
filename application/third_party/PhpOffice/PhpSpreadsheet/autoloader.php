<?php
spl_autoload_register(function ($class_name) {
	$preg_match = preg_match('/^PhpOffice\\\PhpSpreadsheet\\\/', $class_name);

	if (1 === $preg_match) {
		$class_name = preg_replace('/\\\/', '/', $class_name);
		$class_name = preg_replace('/^PhpOffice\\/PhpSpreadsheet\\//', '', $class_name);
		require_once(__DIR__ . '/' . $class_name . '.php');
	}

    $preg_match_zipstream = preg_match('/^ZipStream\\\/', $class_name);
    if ($preg_match_zipstream === 1) {
        $class_name = preg_replace('/\\\/', '/', $class_name);
        $class_name = preg_replace('/^ZipStream\\//', '', $class_name);
        require_once(__DIR__ . '/ZipStream/' . $class_name . '.php');
        return;
    }
});

