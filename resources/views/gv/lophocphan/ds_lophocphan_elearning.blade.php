@extends('gv.master')
@section('content')
    <!-- page content -->
        <!-- top tiles -->
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">

                    <h2>Danh sách lớp học phần Elearning
                        <small>
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <select class="hocky">
              <?php
                $hk1 = "";
                $hk2 = "";
                $hk3 = "";
              ?>
              @if ($nhHienhanh["hocky"]==1)
              @php
                  $hk1 = "selected";
              @endphp
              @elseif ($nhHienhanh["hocky"]==2)
              @php
                  $hk2 = "selected";
              @endphp

              @elseif ($nhHienhanh["hocky"]==3)
              @php
                  $hk3 = "selected";
              @endphp
              @endif

                 <option {{$hk1}} value="1">Học kỳ 1</option>
                  <option  {{$hk2}} value="2">Học kỳ 2</option>
                  <option  {{$hk3}} value="3">Học kỳ hè</option>
            </select>
            <!-- Năm học -->
            <select class="namhoc">
              @foreach ($namhoc as $item)
                <?php
                $namhientai = "";
                ?>
                @if ($nhHienhanh["id"]==$item['id'])
                @php
                    $namhientai = "selected";
                @endphp
                @else
                  $namhientai = "";
                @endif
                <option {{$namhientai}} value="{!! $item['id'] !!}">
                  Năm học {!! $item['nambatdau'] !!} - {!! $item['namketthuc'] !!}
                </option>
              @endforeach
            </select>
                        </small>
                    </h2>
                    <div class="clearfix"></div>
                </div>
                <!-- đoạn cần ajax -->
                <div class="x_content">

                    <p class="text-muted font-13 m-b-30"></p>
                    <table id="datatable-buttons" class="table table-striped table-bordered">

                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Lớp học phần</th>
                            <th>Số lượng SV</th>
                            <th>Thời khóa biểu</th>
                            <th>Liên kết nhanh</th>
                        </tr>
                        </thead>

                        <tbody class="lophocphan">

                        <?php $stt=1; ?>
                        @foreach($dsLophp as $item)
						<?php
							//if ($item->lhp_id != "") continue;
						?>
                                    
                            <tr class="even pointer">
                                <td class=" " align="center">{!! $stt++ !!}</td>
                                <td class=" ">{!! $item->tenlop !!}</td>
                                <td class=" ">{!! $item->soluong !!}</td>
                                <td class=" ">Tuần {!! $item->tuan !!} <br /> Phòng {!! $item->phong !!} <br /> Thứ {!! $item->thu !!} <br> Tiết {!! $item->tiet !!}</td>
                                <td class=" ">
                                    <code><a target="_blank" href="http://elearning.sict.udn.vn/user/index.php?id={!! $item->ghichu !!}">Danh sách lớp Elearning</a></code>
                                </td>
                                <td class=" ">
									<?php
									if ($item->ghichu != ""){
									?>
                                    <code><a target="_blank" href="http://elearning.sict.udn.vn/course/view.php?id={!! $item->ghichu !!}" name="diem">Elearning Link</a></code>
									<?php
									}else if ($item->lhp_id != ""){
									?>
									<code><a target="_blank" href="http://elearning.sict.udn.vn/course/view.php?id={!! $item->ghichu !!}" name="diem">Thêm bài tập assignment</a></code>
									<?php
									}else{
									?>
									<span style="color: red">Liên lạc với Tổ đào tạo để tạo lớp</span>
									<?php
									}
									?>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- đoạn cần ajax -->
            </div>
        </div>


        <!-- /top tiles -->
    <script type="text/javascript">

        function loadModelsSelectHocky(_hocky,_namhoc,_id_gv)
        {
            var url = "{{ url('get_ajax_hocky') }}";
            var token = '{{ csrf_token() }}';

            $.post(url,{namhoc:_namhoc, hocky:_hocky,id_gv:_id_gv,page: 1, _token:token},function(data){
                $('.lophocphan').html(data);
            });
        }

        $(document).ready(function(){
            $('.hocky').change(function(){
                $hocky = $(this).val();
                $namhoc = $('.namhoc').val();
                $id_gv = "{!! $ttGv['id'] !!}";
                loadModelsSelectHocky($hocky,$namhoc,$id_gv);
            });
        });

        function loadModelsSelectNamhoc(_hocky,_namhoc,_id_gv)
        {
              var url = "{{ url('get_ajax_namhoc') }}";
              var token = '{{ csrf_token() }}';
              $.post(url,{namhoc:_namhoc, hocky:_hocky,id_gv:_id_gv,page: 1, _token:token},function(data){
                  $('.lophocphan').html(data);
              });
        }  

        $(document).ready(function(){
          $('.namhoc').change(function(){
              $hocky = $('.hocky').val();
              $namhoc = $(this).val();
              $id_gv = "{!! $ttGv['id'] !!}";
              loadModelsSelectNamhoc($hocky,$namhoc,$id_gv);
          });
        });
    </script>
    <!-- /page content -->
@stop