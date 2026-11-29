<?php
$i=0;
$count = count ($dsLophp);
      
            foreach($dsLophp as $item){
				$check = $item->thu."_".$item->phong."_".$item->tiet;
				foreach($dsLophp as $item_check){
					$check2 = $item_check->thu."_".$item_check->phong."_".$item_check->tiet;
				
					if ($check == $check2 && $item->email != $item_check->email){
						echo "<br/><hr/>";
						echo "<span style='color:red'>Trùng với lớp HP: ";
						echo $item_check->tenlop."(".$item_check->chucdanh." ".$item_check->hodem." ".$item_check->ten.")</span>";
								
						?>
						<!--"idlop":"{!! $item->id !!}" -->
		"tenlop":"{!! $item->tenlop !!}",
		"tengv":"{!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}",
		"phong":"{!! $item->phong !!}",
		"thu":"{!! $item->thu !!}",
		"tiet":"{!! $item->tiet !!}"
						<?php
					}
				}
			}
			?>