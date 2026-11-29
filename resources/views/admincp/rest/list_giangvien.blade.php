<?php
$i=0;

$count = count ($dsGv);

?>
[
                    @foreach($dsGv as $item)
<?php
$i++;
?>
{
							"hoten" : "{!! $item->hodem !!} {!! $item->ten !!} ",
                            "phone" : "{!! $item->phone !!}",
                            "chucdanh" : "{!! $item->chucdanh !!}",
							"email" : "{!! $item->email !!}",
							"tendonvi" : "{!! $item->tendonvi !!}"
       }
			<?php
				if ($i == $count) continue;
			?>
			,
            @endforeach
       
]