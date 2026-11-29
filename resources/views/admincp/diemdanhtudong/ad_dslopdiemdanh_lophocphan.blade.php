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
            }
			<?php
				if ($i == $count) continue;
			?>
			,
            @endforeach
       
]
	  