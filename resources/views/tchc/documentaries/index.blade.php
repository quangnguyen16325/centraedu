@extends('admincp.ad_master')
@section('content')
        <div class="col-md-12 col-sm-12 col-xs-12">

  {{-- {!! Form::open(['action' => ['DocumentariesController@destroy',$c->id], 'method' => 'DELETE']) !!}
    <input type="hidden" name="genre" value="0">
    <input type="submit" class="btn btn-link" value="Xóa">
  {!! Form::close() !!} --}}

<div class="row">
  <div class="col-12 col-md-7">


<?php  
//@if (\App\Entity\UserDepartments::where('id_user', session()->get('id'))->where('id_don_vi', 1)->count())
	?>


  <a class="btn btn-success btn-lg" href="/congvan/congvanden/create">Tải lên công văn</a>

  <hr>
  <?php
  //@endif
  ?>
  @if (count($cameDocumentaries))

    <table  class="table table-stripped">
      <tr>
        <th scope="col">Số cục bộ</th>
        <th scope="col">Số</th>
        <th scope="col">Trích yếu</th>
        <th scope="col" width="20%">Chi tiết</th>
        <th scope="col" width="30%" >Thao tác</th>
      </tr>


    @foreach ($cameDocumentaries as $c)
      @php
        if (!isset($c->index))
          $c = $c->detail;

      @endphp



      <tr>
        <th scope="row">{{ $c->local_index }}</th>
        <td>{{ $c->index }}</td>

        <td>{{ $c->abstract }}</td>

        <td> <b>Ban hành ngày</b> {{ $c->release_date }}
            <br>
            <b>bởi</b> {{ $c->from->name }}
            
        </td>
		<td>
		<div class="d-flex">
              <a href="/congvan/congvanden/{{ $c->id }}" class="btn btn-primary"> Xem chi tiết</a>
              
			  <a id="pop" style="cursor:pointer;" class="btn-success btn hienthi" href="/congvan/quickview/<?php echo $c->id;?>"> <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
  <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
</svg> Xem nhanh</a>
		<br/>
		<br/>
	   
              
			  <?php
			  
			  //THEM XOA SUA
			   if (session()->get('email') == "hanhchinh@vku.udn.vn"){
				  ?>


                <a href="/congvan/congvanden/{{ $c->id }}/edit" class="btn btn-primary"><i class="icon-edit"></i> Chỉnh sửa</a>

                <div class="modal fade" id="deleteModal-{{ $c->id }}" tabindex="-1" role="dialog" aria-labelledby="modalLabel-{{ $c->id }}" aria-hidden="true">
                  <div class="modal-dialog" role="document">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="modalLabel-{{ $c->id }}"><i class="icon-delete"></i> Xóa công văn đến</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="modal-body">
                        Bạn có thực sự muốn xóa công văn này
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Thôi</button>
                        <form action="/congvan/congvanden/{{ $c->id }}" method="POST">
                          <input type="hidden" name="_method" value="DELETE"/>
                          @csrf
                          <button type="submit" class="btn btn-primary">Xóa</button>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>

                <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#deleteModal-{{ $c->id }}">
                 <i class="icon-delete"></i> Xóa
                </button>
				<?php
			   }
              //@endif
			  ?>

            </div>
		</td>

      </tr>
	  


    @endforeach
    </table>

    {{-- </div> --}}

  @else
    <span>Không có công văn </span>
  @endif
  @if (method_exists($cameDocumentaries, 'links'))
    {{ $cameDocumentaries->links() }}
  @endif
  </div>
  <div class="col-12 col-md-5">
    @if (isset($tasks))


    <h2>Công việc phân công của tôi</h2>

      <table class="table table-striped">
        <tr>
          <th scope="col">Công việc</th>
          <th scope="col">Thuộc công văn</th>
          <th scope="col">Thời hạn</th>
          <th scope="col">Trạng thái</th>
        </tr>
        @foreach ($tasks as $t)
          <tr>

            <td width="20%">
			
			
			<br/>
			<?php echo $t->content;?><br/>
			</td>
            <td>
			<b>Công văn: </b><i>
			<?php
			$cv = DB::select("SELECT * FROM table_congvan_congvanden WHERE id = ".$t->id_cong_van_den);
			echo $cv[0]->index. "</i> ".$cv[0]->abstract;
			?>
			
			<a href="/congvan/congvanden/{{ $t->id_cong_van_den }}"><button class="btn btn-warning">Xem</button></a> </td>
            <td>{{ $t->deadline }}</td>

            <td>

                @if ($t->status == 0)
                  <a target="_blank" href="/congvan/tasks/{{$t->id}}/edit" class="btn btn-success"> Báo cáo </a>
                @else
                  <span v-else style="color: green">Hoàn thành</span>
                @endif


            </td>
          </tr>
        @endforeach

      </table>
      @endif
  </div>
  
  <script type="text/javascript">
				$.noConflict();
				jQuery( document ).ready(function( $ ) {
 
					$('body').on('click', 'a#pop', function (e) {
						e.preventDefault();
						var page = $(this).attr("href")
						var pagetitle = $(this).attr("title")
						var $dialog = $('<div></div>')
						.html('<iframe style="border: 0px; " src="' + page + '" width="100%" height="100%"></iframe>')
						.dialog({
							autoOpen: false,
							modal: true,
							height: 1025,
							width: "90%",
							title: pagetitle
						});
						$dialog.dialog('open');
					});
				});
			</script>
</div>
</div>


@stop