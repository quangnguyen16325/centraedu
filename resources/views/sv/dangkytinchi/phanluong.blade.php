@extends('sv.sv_master')
@section('content')
<!-- page content -->
 <?php
 $content = json_decode(\App\Helpers\CacheHelper::getRaw("home/dangkytinchi.json"));
		echo $content;
		?>
@stop