<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết quả thi thử {{ $examLabel }}</title>
</head>

<body style="margin:0;padding:0;background:#f4f7fb;font-family:Arial,sans-serif;color:#333;line-height:1.6;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f7fb;padding:28px 0;">
<tr>
<td align="center">

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="width:100%;max-width:680px;table-layout:fixed;background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 8px 24px rgba(0,0,0,0.08);">

    <tr>
        <td style="background:#4e2a30;background:linear-gradient(135deg,#C81035,#4e2a30);padding:28px;text-align:center;color:#ffffff;">
            @if(!empty($logoPath))
                <div style="text-align:center;margin-bottom:14px;">
                    <img src="{{ $message->embed($logoPath) }}" alt="{{ $brandName }}" style="max-width:160px;height:auto;">
                </div>
            @endif

            <h1 style="margin:0;font-size:24px;line-height:1.4;color:#ffffff;">
                Kết quả thi thử {{ $examLabel }}
            </h1>

            <p style="margin:8px 0 0;font-size:15px;color:#ffffff;opacity:0.95;">
                Ngày thi: {{ $date }}
            </p>
        </td>
    </tr>

    <tr>
        <td style="padding:30px 34px;">
            <p style="font-size:16px;margin-top:0;">
                @if(!empty($studentName))
                    Chào bạn <strong>{{ $studentName }}</strong>,
                @else
                    Chào bạn,
                @endif
            </p>

            <p>
                Cảm ơn bạn đã tham gia kỳ thi thử {{ $examLabel }}
                do <strong>{{ $brandName }} Tiếng Nhật</strong> tổ chức vào ngày {{ $date }}.
            </p>

            <p>
                Trước hết, chúc mừng bạn đã hoàn thành bài thi. Việc dành thời gian ôn luyện
                và tham gia thi thử là một bước quan trọng giúp bạn đánh giá năng lực hiện tại,
                nhận biết những điểm cần cải thiện và chuẩn bị tốt hơn cho kỳ thi {{ $examFamily }} chính thức sắp tới.
            </p>

            <p>
                {{ $brandName }} gửi tới bạn kết quả chi tiết của bài thi như sau:
            </p>

            <div style="background:#FFF1F4;border:1px solid #F8B4C0;border-radius:14px;padding:22px;margin:26px 0;">
                <h2 style="margin:0 0 14px;color:#C81035;font-size:20px;">
                    I/ KẾT QUẢ THI {{ $examLabel }}
                </h2>

                <table width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="padding:10px 0;border-bottom:1px solid #FAD1D9;">
                            <strong>Trình độ dự thi</strong>
                        </td>
                        <td align="right" style="padding:10px 0;border-bottom:1px solid #FAD1D9;">
                            {{ $level }}
                        </td>
                    </tr>

                    @if(!empty($resultBand))
                        <tr>
                            <td style="padding:10px 0;border-bottom:1px solid #FAD1D9;">
                                <strong>Mức đạt</strong>
                            </td>
                            <td align="right" style="padding:10px 0;border-bottom:1px solid #FAD1D9;">
                                {{ $resultBand }}
                            </td>
                        </tr>
                    @endif

                    <tr>
                        <td style="padding:14px 0;">
                            <strong>Tổng điểm</strong>
                        </td>
                        <td align="right" style="padding:14px 0;">
                            <span style="display:inline-block;background:#4e2a30;color:#ffffff;padding:8px 18px;border-radius:999px;font-size:18px;font-weight:bold;">
                                {{ $totalScore }}
                            </span>
                        </td>
                    </tr>
                </table>

                <div style="margin-top:14px;">
                    <p style="margin:0 0 10px;">
                        <strong>Kết quả từng phần:</strong>
                    </p>

                    @foreach ($sectionScores as $sectionName => $score)
                        <div style="background:#ffffff;border-radius:10px;padding:12px 14px;margin-bottom:8px;border:1px solid #FAD1D9;">
                            <span style="font-weight:bold;color:#374151;">
                                {{ $sectionName }}
                            </span>
                            <span style="float:right;color:#4e2a30;font-weight:bold;">
                                {{ $score }}
                            </span>
                            <div style="clear:both;"></div>
                        </div>
                    @endforeach
                </div>
            </div>

            <h2 style="color:#C81035;font-size:20px;margin-top:28px;">
                II/ HỖ TRỢ TỪ {{ mb_strtoupper($brandName) }}
            </h2>

            <p>
                Bạn cũng đừng lo nếu kết quả hiện tại chưa đạt như kỳ vọng 😊
            </p>

            <p>
                Điều quan trọng sau mỗi bài thi thử là hiểu được mình đang mạnh ở đâu,
                còn thiếu phần kiến thức nào và cần cải thiện như thế nào.
            </p>

            <p>
                {{ $brandName }} đã chuẩn bị những tài liệu hỗ trợ giúp bạn ôn tập hiệu quả hơn:
            </p>

            <div style="background:#FFF1F4;border:1px solid #F8B4C0;border-radius:14px;padding:20px;margin:22px 0;">
                <p style="margin-top:0;font-size:17px;color:#C81035;">
                    🎁 <strong>Bộ tài liệu ôn tập {{ $examFamily }} dành riêng cho bạn gồm:</strong>
                </p>

                <p style="margin:8px 0;">✓ Chiến lược tăng điểm nhanh theo từng đối tượng</p>
                <p style="margin:8px 0;">✓ Bí kíp phân bổ thời gian làm bài và kỹ thuật xử lý từng dạng bài từ N5 → N1</p>
                <p style="margin:8px 0;">✓ 8 chiến lược giữ vững tâm lý và cách xử lý sự cố trong ngày thi</p>
            </div>

            <table role="presentation" align="center" cellpadding="0" cellspacing="0" style="margin:26px auto;">
                <tr>
                    <td align="center" bgcolor="#C81035" style="background:#C81035;border:1px solid #AF0D2E;border-radius:12px;box-shadow:0 4px 12px rgba(200,16,53,0.18);">
                        <a href="https://m.me/ThiThuJLPT.edura/" target="_blank" rel="noopener noreferrer"
                           style="display:inline-block;padding:15px 28px;color:#ffffff;font-family:Arial,sans-serif;font-size:16px;line-height:22px;font-weight:bold;text-align:center;text-decoration:none;border-radius:12px;">
                            Nhận tài liệu {{ $examFamily }} <span aria-hidden="true" style="padding-left:8px;">→</span>
                        </a>
                    </td>
                </tr>
            </table>

            <p>
                Đội ngũ {{ $brandName }} sẽ gửi ngay bộ tài liệu phù hợp với trình độ của bạn.
            </p>

            <div style="text-align:center;margin:26px 0;">
                <a href="https://zalo.me/0914491211"
                   style="display:inline-block;background:#4e2a30;color:#ffffff;text-decoration:none;padding:13px 28px;border-radius:999px;font-weight:bold;">
                    📱 Liên hệ Zalo: 0914491211
                </a>
            </div>

            <hr style="border:0;border-top:1px solid #FAD1D9;margin:28px 0;">

            <p>
                Ngoài ra, nếu bạn đang có mục tiêu:
            </p>

            <ul style="padding-left:22px;margin-top:8px;">
                <li>Sử dụng tiếng Nhật tự nhiên hơn trong công việc và cuộc sống tại Nhật</li>
                <li>Cải thiện kỹ năng giao tiếp Kaiwa</li>
                <li>Tiếp tục chinh phục cấp độ {{ $examFamily }} cao hơn trong kỳ thi tiếp theo</li>
            </ul>

            <p>
                Đội ngũ cố vấn {{ $brandName }} sẵn sàng đồng hành cùng bạn thông qua
                <strong>buổi tư vấn 1-1 miễn phí</strong>.
            </p>

            <p>
                Trong buổi tư vấn, {{ $brandName }} sẽ giúp bạn:
            </p>

            <div style="background:#FFF7F9;border-radius:14px;padding:18px;margin:20px 0;border:1px solid #FAD1D9;">
                <p style="margin:8px 0;">✓ Đánh giá trình độ tiếng Nhật hiện tại</p>
                <p style="margin:8px 0;">✓ Xác định những điểm cần cải thiện</p>
                <p style="margin:8px 0;">✓ Xây dựng lộ trình học {{ $examFamily }}/Kaiwa phù hợp với mục tiêu cá nhân</p>
            </div>

            <hr style="border:0;border-top:1px solid #FAD1D9;margin:28px 0;">

            <p>
                Cảm ơn bạn đã đồng hành cùng {{ $brandName }}.
            </p>

            <p>
                Chúng tôi sẽ luôn sát cánh và hỗ trợ bạn trên hành trình chinh phục tiếng Nhật.
            </p>

            <p style="margin-bottom:0;">
                <strong>Đội ngũ {{ $brandName }} Tiếng Nhật</strong>
            </p>
        </td>
    </tr>

    <tr>
        <td bgcolor="#8F0F2A" style="background-color:#8F0F2A;padding:24px;border-radius:0 0 16px 16px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" bgcolor="#8F0F2A" style="width:100%;table-layout:fixed;background-color:#8F0F2A;">
                <tr>
                    <td bgcolor="#8F0F2A" style="padding:0 0 12px;background-color:#8F0F2A;color:#ffffff;font-family:Arial,sans-serif;font-size:17px;line-height:25px;font-weight:bold;">
                        KÊNH THÔNG TIN HỖ TRỢ HỌC VIÊN
                    </td>
                </tr>
                <tr>
                    <td bgcolor="#8F0F2A" style="padding:4px 0;background-color:#8F0F2A;color:#FDECEF;font-family:Arial,sans-serif;font-size:14px;line-height:23px;">
                        📱 Zalo: 0914491211
                    </td>
                </tr>
                <tr>
                    <td bgcolor="#8F0F2A" style="padding:4px 0;background-color:#8F0F2A;color:#FDECEF;font-family:Arial,sans-serif;font-size:14px;line-height:23px;word-wrap:break-word;overflow-wrap:anywhere;word-break:break-word;">
                        🌐 Website:
                        <a href="{{ $brandWebsite }}" target="_blank" style="color:#FFD6DF;text-decoration:none;word-break:break-all;">
                            {{ $brandWebsite }}
                        </a>
                    </td>
                </tr>
                <tr>
                    <td bgcolor="#8F0F2A" style="padding:4px 0;background-color:#8F0F2A;color:#FDECEF;font-family:Arial,sans-serif;font-size:14px;line-height:23px;word-wrap:break-word;overflow-wrap:anywhere;word-break:break-word;">
                        📘 Facebook:
                        <a href="https://www.facebook.com/ThiThuJLPT.edura" target="_blank" style="color:#FFD6DF;text-decoration:none;word-break:break-all;">
                            https://www.facebook.com/ThiThuJLPT.edura
                        </a>
                    </td>
                </tr>
                <tr>
                    <td bgcolor="#8F0F2A" style="padding:4px 0;background-color:#8F0F2A;color:#FDECEF;font-family:Arial,sans-serif;font-size:14px;line-height:23px;word-wrap:break-word;overflow-wrap:anywhere;word-break:break-word;">
                        ▶️ Youtube:
                        <a href="https://www.youtube.com/channel/UCpW5o2co7oh4kxra_lOhjPA" target="_blank" style="color:#FFD6DF;text-decoration:none;word-break:break-all;">
                            https://www.youtube.com/channel/UCpW5o2co7oh4kxra_lOhjPA
                        </a>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

</table>

</td>
</tr>
</table>
</body>
</html>
