<?php
$legendColors = ['#ef4444', '#f97316', '#eab308', '#22c55e', '#3b82f6'];
$legendLabels = ['Hoàn toàn không đồng ý', 'Không đồng ý', 'Phân vân', 'Đồng ý', 'Hoàn toàn đồng ý'];

switch($item['loai']){
    case 1:
    ?>
    <div class="sb-chart-label">
        <i class="fa fa-tag mr-1"></i> {{$item['cauhoi']}}
    </div>
    <?php
    break;
    case 2:
    // Aggregate frequency of responses
    $responses = array_filter($item['traloi'], function($v) { return $v != null && trim($v) !== ''; });
    $totalResponses = count($responses);
    $freq = [];
    foreach ($responses as $v) {
        $normalized = trim($v);
        if (!isset($freq[$normalized])) {
            $freq[$normalized] = 0;
        }
        $freq[$normalized]++;
    }
    arsort($freq); // Sort by count descending
    ?>
    <div class="sb-chart-question">
        <div class="sb-chart-q-title">
            <i class="fa fa-comment-dots"></i> {{$item['cauhoi']}}
            <span style="margin-left: auto; font-size: 12px; color: #8899aa; font-weight: 500;">
                <i class="fa fa-comments mr-1"></i> {{$totalResponses}} câu trả lời
            </span>
        </div>
        <div class="row">
            {{-- Left: Scrollable response list --}}
            <div class="col-md-6">
                <div style="font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px;">
                    <i class="fa fa-list mr-1"></i> Danh sách trả lời
                </div>
                <ul class="sb-essay-list" style="max-height: 280px;">
                    @foreach($item['traloi'] as $value)
                        @if($value != null && trim($value) !== '')
                            <li><i class="fa fa-quote-left mr-2" style="color: #d1d9e6; font-size: 10px;"></i>{{$value}}</li>
                        @endif
                    @endforeach
                </ul>
            </div>
            {{-- Right: Frequency datatable --}}
            <div class="col-md-6">
                <div style="font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px;">
                    <i class="fa fa-chart-bar mr-1"></i> Thống kê tần suất
                </div>
                <div style="border: 1px solid #eef1f6; border-radius: 10px; overflow: hidden; max-height: 280px; overflow-y: auto;">
                    <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
                        <thead>
                            <tr style="background: #f8fafb;">
                                <th style="padding: 10px 14px; text-align: left; font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; border-bottom: 2px solid #eef1f6;">Nội dung</th>
                                <th style="padding: 10px 14px; text-align: center; font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; width: 70px; border-bottom: 2px solid #eef1f6;">SL</th>
                                <th style="padding: 10px 14px; text-align: center; font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; width: 70px; border-bottom: 2px solid #eef1f6;">Tỉ lệ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($freq as $text => $count)
                                <tr style="border-bottom: 1px solid #f0f3f8;">
                                    <td style="padding: 8px 14px; color: #2c3e50; max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{$text}}">{{$text}}</td>
                                    <td style="padding: 8px 14px; text-align: center; font-weight: 600;">{{$count}}</td>
                                    <td style="padding: 8px 14px; text-align: center;">
                                        <span style="background: #eff6ff; color: #3b82f6; padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: 600;">
                                            {{ $totalResponses > 0 ? round($count / $totalResponses * 100, 1) : 0 }}%
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr style="background: #f0fdf4; border-top: 2px solid #1abc9c;">
                                <td style="padding: 10px 14px; font-weight: 700; color: #16a085;">
                                    <i class="fa fa-calculator mr-1"></i> Tổng cộng
                                </td>
                                <td style="padding: 10px 14px; text-align: center; font-weight: 800; color: #16a085; font-size: 15px;">{{$totalResponses}}</td>
                                <td style="padding: 10px 14px; text-align: center;">
                                    <span style="background: #1abc9c; color: #fff; padding: 2px 10px; border-radius: 12px; font-size: 11px; font-weight: 700;">100%</span>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php
    break;
    case 3:
    ?>
    <div class="sb-chart-label">
        <i class="fa fa-info-circle mr-1"></i> {{$item['cauhoi']}}
    </div>
    <?php
    break;
    case 4:
    ?>
    <div class="sb-chart-question">
        <div class="sb-chart-q-title">
            <i class="fa fa-question-circle"></i> {{$item['cauhoi']}}
        </div>
        <div class="row align-items-center">
            <div class="col-md-5 text-center">
                <canvas id="chart{{$item['id']}}" style="max-width: 240px; margin: 0 auto;"></canvas>
            </div>
            <div class="col-md-7">
                <ul class="sb-chart-legend">
                    @for($j = 0; $j < 5; $j++)
                        <li>
                            <span class="legend-dot" style="background: {{$legendColors[$j]}};"></span>
                            <span class="legend-count">{{$item['traloi'][$j+1]}} ({{$item['traloi_percent'][$j+1]}}%)</span>
                            {{$legendLabels[$j]}}
                        </li>
                    @endfor
                    <li style="border-top: 1px solid #eef1f6; padding-top: 10px; margin-top: 4px;">
                        <span class="legend-dot" style="background: #1abc9c;"></span>
                        <span class="legend-count" style="color: #1abc9c;">{{$item['avg']}}</span>
                        <strong>Trung bình</strong>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <?php
    break;
    case 5:
    ?>
    <div class="sb-chart-section">
        <i class="fa fa-layer-group mr-1"></i> {{$item['cauhoi']}}
    </div>
    <?php
    break;
    case 8:
    ?>
    <div class="sb-chart-question">
        <div class="sb-chart-q-title">
            <i class="fa fa-list-ul"></i> {{$item['cauhoi']}}
        </div>
        <div class="row align-items-center">
            <div class="col-md-5 text-center">
                <canvas id="chart{{$item['id']}}" style="max-width: 240px; margin: 0 auto;"></canvas>
            </div>
            <div class="col-md-7">
                <ul class="sb-chart-legend">
                    @forelse($item['label'] as $key_label => $value_label)
                        <li>
                            <span class="legend-dot" style="background: {{$legendColors[$loop->index % 5]}};"></span>
                            <span class="legend-count">{{$item['traloi'][$key_label]}} ({{$item['traloi_percent'][$key_label]}}%)</span>
                            {{$value_label}}
                        </li>
                    @empty
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
    <?php
    break;
    default: break;
}
?>