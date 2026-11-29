<?php
$i=0;

$count = count ($results_noibat);
?>
[
                    @foreach($results_noibat as $item)
					
<?php
$i++;
?>
{
							"tenlop" : "{!! $item->tenlop !!}",
                            "chucdanh" : "{!! $item->chucdanh !!}",
                            "hodem" : "{!! $item->hodem !!}",
                            "ten" : "{!! $item->ten !!}",
							"ngaybaonghi" : "{!! $item->ngaybaonghi !!}"
       }
			<?php
				if ($i == $count) continue;
			?>
			,
            @endforeach
       
]