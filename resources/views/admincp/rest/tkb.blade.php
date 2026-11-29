<?php
$i=0;

$count = count ($lophocphan);

?>
[
                    @foreach($lophocphan as $item)
<?php
$i++;
?>
{
							"masv" : "{!! $ttSv->masv!!}",
							"ten" : "{!! $ttSv->hodem!!} {!! $ttSv->ten!!}",
                            "tenlop" : "{!! $item->tenlop !!}",
                            "chucdanh" : "{!! $item->chucdanh !!}",
                            "hoten" : "{!! $item->hodem !!} {!! $item->ten !!}",
							"tuan" : "{!! $item->tuan !!}",
							"thu" : "{!! $item->thu !!}",
							"tiet" : "{!! $item->tiet !!}",
							"phong" : "{!! $item->phong !!}"
       }
			<?php
				if ($i == $count) continue;
			?>
			,
            @endforeach
       
]