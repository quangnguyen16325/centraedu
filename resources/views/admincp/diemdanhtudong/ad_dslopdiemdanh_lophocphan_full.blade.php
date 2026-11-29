<?php
$i=0;
$count = count ($dsLophp);
?>
[
      
            @foreach($dsLophp as $item)
<?php
$i++;
?>
{
				"idlop":"{!! $item->id !!}",
				"tenlop":"{!! $item->tenlop !!}",
				"tengv":"{!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}",
				"phong":"{!! $item->phong !!}",
				"thu":"{!! $item->thu !!}",
				"tiet":"{!! $item->tiet !!}"
            },
            @endforeach

			[

			<?php
			$i=0;
			
			?>
			@foreach($dsSv as $item)
<?php
$i++;
$count = count ($dsSv);
?>
				{
					"masv":"{!! $item->masv !!}",
					"hoten":"{!! $item->hodem !!} {!! $item->ten !!}",
					"tenlop":"{!! $item->tenlop !!}"
				}
			<?php
				if ($i == $count) {continue;}
			?>
			,
            @endforeach
	]
]
	  