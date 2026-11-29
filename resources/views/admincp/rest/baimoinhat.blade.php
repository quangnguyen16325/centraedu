<?php
$i=0;

$count = count ($results_noibat);

?>
[
                    @foreach($results_noibat as $item)
					
<?php
$i++;

$content  = addslashes(json_encode($item->Content, JSON_UNESCAPED_UNICODE));

$title = addslashes(json_encode($item->Title));

//$content  = json_encode($item->Content);

?>
{
							"CmsID" : "{!! $item->CmsID !!}",
                            "CategoryName" : "{!! $item->CategoryName !!}",
                            "Title" : "{!! $title !!}",
							"Content" : "{!! $content !!}",
							"Attachment" : "{!! $item->Attachment !!}",
							"CreatedDate" : "{!! $item->CreatedDate !!}",
							"UpdatedDate" : "{!! $item->UpdatedDate !!}",
							"Slug" : "{!! $item->Slug !!}"
       }
			<?php
				if ($i == $count) continue;
			?>
			,
            @endforeach
       
]