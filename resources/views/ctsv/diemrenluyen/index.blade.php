@extends('admincp.ad_master')

@section('content')
<link href="/public/css/admin_css.css" rel="stylesheet">
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Tổng hợp điểm rèn luyện</h2>
		</div>
		<br/>
    <div class="row">
          <div class="card">
			
			<div class="card-body">
				<div class="row">
					<div class="col-md-3">
					&nbsp;
					</div>
					<div class="col-md-9">
						<form action="{{route('admin.danhgiarenluyen.importexcel')}}" method="post" enctype="multipart/form-data">
							{{ csrf_field() }}
							<div class="form-group row">
								<div class="col-md-9">
									<input class="form-control-file" type="file" accept=".doc,.docx,.pdf,.jpg,.jpeg,.png" max="10240" name="excel_file">
								</div>
								<div class="col-md-3">
									<input class="btn btn-primary" type="submit" value="Tải lên">
								</div>
							</div>
						</form>
						<p>Chấp nhận file xls, xlsx, csv</p>
					</div>
				</div>
			</div>
		</div>
    </div>
    </div>
    </div>
    </div>
@endsection
