<!-- LEFT -->
<?php
require_once(MODELS_PATH."CmsCategories.php");
require_once(MODELS_PATH."Cms.php");
		$objCmsCategories = new CmsCategories();
		$objCms = new Cms();
		
		?>
		
<div class="clearfix floatl" style="position:relative; min-height:600px;" id="fav">

		
	<div id="accordian">
		<ul id="navigation">
		<li><h1 class="accordion-title">DBA.EDU.VN</h1></li>
					
		<?php
		
		$type = getInput ( 'type' );	
		$slug2 = getInput ( 'slug2' );
		$slug = getInput ( 'slug' );
		if ($type == "gioi-thieu")
		{
		
		?>
			<li> <a class="head" href="#">Giới thiệu</a>
				<ul class="favsection">
				<?php
				$objCmsCate = $objCms->getAllLatestActiveCms($type, 0, 10, 'ASC');
				if(is_array($objCmsCate) && count($objCmsCate) > 0)
				{			
					$i=0;
					
					
					foreach ($objCmsCate as $nav)
					{
						$i++;
						//var_dump($_GET);
						$active = ($nav['Slug'] == $_GET['slug']) ? " class=\"active\"" : "";
						echo<<<EOF
						<li{$active}><span class="rank">{$i}.</span>
								<div class="link">
									<a href="{$url['home']}{$nav['cSlug']}/{$nav['Slug']}.html">{$nav['Title']}</a>
								</div>
							</li>

EOF;
					}
				}
				?>
		
				</ul>
			</li>
		<?
		}
		else if ($type == "tin-tuc")
		{
		?>
			<li> <a class="head" href="#">Tin tức</a>
				<ul class="favsection">
				<?php
				$objCmsCategories = new CmsCategories();
				$objCmsCate = $objCmsCategories->getCategoriesByParent(null, 'tin-tuc');
				if(is_array($objCmsCate) && count($objCmsCate) > 0)
				{			
					$i=0;
					
					
					foreach ($objCmsCate as $nav)
					{
						$i++;
						//var_dump($_GET);
						$active = ($nav['Slug'] == $_GET['slug']) ? " class=\"active\"" : "";
						echo<<<EOF
						<li{$active}><span class="rank">{$i}.</span>
								<div class="link">
									<a href="{$url['home']}{$nav['Slug']}/{$nav['cSlug']}/">{$nav['cName']}</a>
								</div>
							</li>

EOF;
					}
				}
				?>
		
				</ul>
			</li>
		<?
		}
		else if ($type == "tuyen-sinh" || $type == "chuong-trinh-dao-tao")
		{
		
		?>
			<li> <a class="head" href="#">Tuyển sinh</a>
				<ul class="favsection">
				<?php
				$objCmsCategories = new CmsCategories();
				$objCmsCate = $objCmsCategories->getCategoriesByParent(null, 'tuyen-sinh');
				if(is_array($objCmsCate) && count($objCmsCate) > 0)
				{			
					$i=0;
					
					
					foreach ($objCmsCate as $nav)
					{
						$i++;
						//var_dump($_GET);
						$active = ($nav['Slug'] == $_GET['slug']) ? " class=\"active\"" : "";
						if ($active == "")
						{
							$active = ($nav['cSlug'] == $_GET['slug2']) ? " class=\"active\"" : "";
						}
						
						echo<<<EOF
						<li{$active}><span class="rank">{$i}.</span>
								<div class="link">
									<a href="{$url['home']}{$nav['Slug']}/{$nav['cSlug']}/">{$nav['cName']}</a>
								</div>
							</li>

EOF;
						if ($i == 1)
						{
						$i++;
						
						$active = ($nav['Slug'] == $_GET['slug']) ? " class=\"active\"" : "";
						echo<<<EOF
						<li{$active}><span class="rank">{$i}.</span>
								<div class="link">
									<a href="{$url['home']}chuong-trinh-dao-tao/">Các chuyên ngành đào tạo</a>
								</div>
							</li>
EOF;
						
							$objCmsCate2 = $objCmsCategories->getCategoriesByParent(null, 'chuong-trinh-dao-tao');
							
							$type = 'chuong-trinh-dao-tao';
						
							foreach ($objCmsCate2 as $nav)
							{
							
								$active = ($nav['cSlug'] == $_GET['slug']) ? " class='active'" : "";
								echo<<<EOF
									<li style="height:22px;" {$active}></span>
										<div class="link" style="margin-left:20px;">
											<a href="{$url['home']}{$type}/{$nav['cSlug']}.html">* {$nav['cName']}</a>
										</div>
									</li>
EOF;
							}
								
						}
					}
				}
				?>
		
				</ul>
			</li>
		<?
		}
		?>
				
		</ul>
			
		<br/>
		<div>
			<a href="http://cie.due.edu.vn"><object classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=7,0,19,0" width="190" height="250">
			<embed src="http://due.edu.vn/DHKTsua.swf" quality="medium" pluginspage="http://www.macromedia.com/go/getflashplayer" type="application/x-shockwave-flash" width="190" height="250"></object></a>
		</div>
							
	</div>
</div>