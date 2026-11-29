<?php
switch($item['loai']){
    case 1:
    ?>
    <tr class="sb-label-row">
        <td colspan="2" style="font-weight: 700;">
            <i class="fa fa-tag mr-1" style="color: #1abc9c;"></i> {{$item['cauhoi']}}
        </td>
        <td style="text-align: center;" colspan="6">
            <span style="font-weight: 700; color: #1abc9c;">{{$item['avg']}}</span>
        </td>
    </tr>
    <?php
    break;

    case 4:
    ?>
    <tr>
        <td style="text-align: center; font-weight: 600; color: #8899aa;">{{$i}}</td>
        <td style="font-weight: 500;">{{$item['cauhoi']}}</td>
        <td style="text-align: center;">
            <span style="background: #fef2f2; color: #ef4444; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">{{$item['traloi']['1']}}</span>
        </td>
        <td style="text-align: center;">
            <span style="background: #fff7ed; color: #f97316; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">{{$item['traloi']['2']}}</span>
        </td>
        <td style="text-align: center;">
            <span style="background: #fefce8; color: #eab308; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">{{$item['traloi']['3']}}</span>
        </td>
        <td style="text-align: center;">
            <span style="background: #f0fdf4; color: #22c55e; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">{{$item['traloi']['4']}}</span>
        </td>
        <td style="text-align: center;">
            <span style="background: #eff6ff; color: #3b82f6; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">{{$item['traloi']['5']}}</span>
        </td>
        <td style="text-align: center; font-weight: 700; font-size: 16px; color: #2c3e50;">{{$item['avg']}}</td>
    </tr>
    <?php
    break;

    case 5:
    ?>
    <tr class="sb-section-row">
        <td colspan="8">
            <i class="fa fa-layer-group mr-1"></i> {{$item['cauhoi']}}
        </td>
    </tr>
    <?php
    break;
    default: break;
}
?>