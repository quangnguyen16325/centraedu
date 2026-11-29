<?php
$i=0;
$count = count ($dsSv);
?>
[
                    @foreach($dsSv as $item)
<?php
$i++;
?>
{
                            "masv" : "{!! $item->masv !!}",
                            "hoten" : "{!! $item->hodem !!} {!! $item->ten !!}"
       }
			<?php
				if ($i == $count) continue;
			?>
			,
            @endforeach
       
]