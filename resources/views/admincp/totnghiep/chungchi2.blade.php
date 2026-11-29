
                <table class="table table-striped jambo_table bulk_action">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Mã sinh viên</th>
                        <th>Họ đệm</th>
                        <th>Tên</th>
                        <th>Thể chất</th>
                        <th>Quốc phòng</th>
                        <th>Ngoại ngữ</th>
                        <th>Tin học</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody class="dsdiem">
                    <?php $stt=1; ?>
                    @foreach($dsSv as $item)
                        <tr>
                            <td scope="row">{!! $stt++ !!}</td>
                            <td>{!! $item['masv'] !!}</td>
                            <td>{!! $item['hodem'] !!}</td>
                            <td>{!! $item['ten'] !!}</td>
                            <td>{!! $item['thechat'] !!}</td>
                            <td>{!! $item['quocphong'] !!}</td>
                            <td>{!! $item['ngoaingu'] !!}</td>
                            <td>{!! $item['tinhoc'] !!}</td>
                            <td></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
