<?php
if (! defined ( 'TGTT_PATH' )) {
	define ( "TGTT_PATH", '/' );
}

//@Smtp Mail
if (!defined('SMTP_HOST')) {
	define ( "SMTP_HOST", "smtp.gmail.com" );
	define ( "SMTP_PORT", 465 );
	define ( "SMTP_SECURE", "ssl" );
	define ( "SMTP_USERNAME", "no-reply@sict.udn.vn" );
	define ( "SMTP_PASSWORD", "sictudn1234");
	define ( "SMTP_TO", "bientap@sict.udn.vn" );
}



//Url
if (! defined ( 'BASE_URL' )) {
	define ( "BASE_URL", 'https://daotao.vku.udn.vn/' );
	//define ( "BASE_URL", 'http://' . $_SERVER ["HTTP_HOST"] . TGTT_PATH );
	//define ( "BASE_URL", 'http://117.3.64.239' . TGTT_PATH );
	//define ( "BASE_URL", 'http://172.16.27.62' . TGTT_PATH );
}

if (! defined ( 'DATA_URL' )) {
	//define ( "DATA_URL", 'http://' . $_SERVER ["HTTP_HOST"] . TGTT_PATH );
	define ( "DATA_URL",  env('CDN_URL').'/public/' );
	//define ( "DATA_URL", 'http://117.3.64.239' . TGTT_PATH );
	//define ( "DATA_URL", 'http://172.16.27.62' . TGTT_PATH );
}

if (! defined ( 'ADMIN_URL' )) {
	define ( "ADMIN_URL", BASE_URL . 'admincp/' );
}

if (! defined ( 'BASE_ADMIN_URL' )) {
	define ( "BASE_ADMIN_URL", BASE_URL . 'admincp/' );
}


//Path
if (! defined ( 'ROOT_PATH' )) {
	//$_SERVER ["DOCUMENT_ROOT"] = substr($_SERVER["SCRIPT_FILENAME"], 0, (stripos($_SERVER["SCRIPT_FILENAME"], $_SERVER["SCRIPT_NAME"])+1));
	//die($_SERVER ["DOCUMENT_ROOT"]);
	define ( "ROOT_PATH", base_path() . "/resources/".TGTT_PATH );
}

if (! defined ( 'ADMIN_PATH' )) {
	define ( "ADMIN_PATH", ROOT_PATH . "admincp/" );
}

//Log
if (! defined ( 'LOG_PATH' )) {
	define ( "LOG_PATH", ROOT_PATH . 'logs/' );
}

if (! defined ( 'IMG_URL' )) {
	define ( 'IMG_URL', BASE_URL . 'images/' );
}

if (! defined ( 'IMG_ADMIN_URL' )) {
	define ( 'IMG_ADMIN_URL', BASE_ADMIN_URL . 'js/' );
}

if (! defined ( 'JS_URL' )) {
	define ( 'JS_URL', BASE_URL . 'js/' );
}

if (! defined ( 'JS_ADMIN_URL' )) {
	define ( 'JS_ADMIN_URL', BASE_ADMIN_URL . 'js/' );
}

if (! defined ( 'CSS_URL' )) {
	define ( 'CSS_URL', BASE_URL . 'css/' );
}

if (! defined ( 'CSS_ADMIN_URL' )) {
	define ( 'CSS_ADMIN_URL', BASE_ADMIN_URL . 'css/' );
}

if (! defined ( 'MODELS_PATH' )) {
	define ( "MODELS_PATH", ADMIN_PATH . 'models/' );
}

if (! defined ( 'VIEWS_PATH' )) {
	define ( "VIEWS_PATH", ROOT_PATH . 'views/home/' );
}

if (! defined ( 'VIEWS_ADMIN_PATH' )) {
	define ( "VIEWS_ADMIN_PATH", ADMIN_PATH . 'views/home/' );
}

if (! defined ( 'VIEWS_COMMON_ADMIN_PATH' )) {
	define ( "VIEWS_COMMON_ADMIN_PATH", VIEWS_ADMIN_PATH . 'common/' );
}

if (! defined ( 'VIEWS_COMMON_PATH' )) {
	define ( "VIEWS_COMMON_PATH", VIEWS_PATH . 'common/' );
}

if (! defined ( 'CONTROLLERS_PATH' )) {
	define ( "CONTROLLERS_PATH", ROOT_PATH . 'controllers/' );
}

if (! defined ( 'CONTROLLERS_ADMIN_PATH' )) {
	define ( "CONTROLLERS_ADMIN_PATH", ADMIN_PATH . 'controllers/' );
}

if (! defined ( 'LIBS_PATH' )) {
	define ( "LIBS_PATH", ADMIN_PATH . 'libs/' );
}

//IMAGE
if (! defined ( 'IMAGE_UPLOAD_URL' )) {
	define ( "IMAGE_UPLOAD_URL", BASE_URL . 'uploads/' );
}

// HEADER
$GLOBALS['head']['CSS'] =  "";
$GLOBALS['head']['HEADER_JS'] = "";


$GLOBALS['head']['HEADER_TITLE'] = 	" Trường Đại học Công nghệ Thông tin và Truyền Thông Việt - Hàn";
$GLOBALS['head']['HEADER_DESCRIPTION']  =  "Trường Đại học Công nghệ Thông tin và Truyền Thông Việt - Hàn là một thành viên của Đại học Đà Nẵng, có nhiệm vụ đào tạo nguồn nhân lực công nghệ thông tin chất lượng cao góp phần tích cực vào sự phát triển của nền công nghiệp công nghệ thông tin Việt Nam, đồng thời tiến hành nghiên cứu khoa học và chuyển giao công nghệ thông tin tiên tiến";
$GLOBALS['head']['HEADER_KEYWORD'] 	= 	"Trường Đại học Công nghệ Thông tin và Truyền Thông Việt - Hàn, Đại học Đà Nẵng";
$GLOBALS['head']['HEADER_ABSOLUTE'] 	= 	"Trường Đại học Công nghệ Thông tin và Truyền Thông Việt - Hàn, Đại học Đà Nẵng";
$GLOBALS['head']['HEADER_IMAGE'] 	= 	"https://daotao.vku.udn.vn/uploads/logo.png";


$GLOBALS['url']['home'] = BASE_URL;
$GLOBALS['url']['admin'] = ADMIN_URL;


?>