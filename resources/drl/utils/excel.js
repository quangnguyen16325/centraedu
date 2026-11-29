import * as FileSaver from 'file-saver';
import ExcelJS from 'exceljs';

const fileType = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;charset=UTF-8';
const fileExtension = '.xlsx';

const numberToLM = (number) => {
	const obj = {
		1: "I",
		2: "II",
		3: "III"
	}
	return obj[Number(number)]
}

export const handleExport = (input, cb) => {
	
	const data = input?.danhGias || [], lop = input?.lop, hocky = input?.hocKy, 
	gv = input?.gv, lt = input?.lt;
    let startSheetData = 7;
    const wb = new ExcelJS.Workbook();
    const worksheet = wb.addWorksheet('blort');

    worksheet.getColumn('A').width = 10
    worksheet.getColumn('B').width = 34
    worksheet.getColumn('C').width = 16
    worksheet.getColumn('D').width = 20
    worksheet.getColumn('E').width = 20
    worksheet.getColumn('F').width = 20
    worksheet.getColumn('G').width = 20

    worksheet.getCell('A1').value = 'ĐẠI HỌC ĐÀ NẴNG';
    worksheet.getCell('A2').value = 'TRƯỜNG ĐẠI HỌC CÔNG NGHỆ THÔNG TIN\nVÀ TRUYỀN THÔNG VIỆT - HÀN';
    worksheet.getCell('D1').value = 'CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM';
    worksheet.getCell('D2').value = 'Độc lập - Tự do - Hạnh phúc';
    worksheet.getCell('A3').value = 'KHOA KHOA HỌC MÁY TÍNH';
    worksheet.getCell('A4').value = 'BẢNG TỔNG HỢP KẾT QUẢ RÈN LUYỆN CỦA SINH VIÊN';
    worksheet.getCell('A5').value = `HỌC KỲ ${numberToLM(hocky?.hocky)} NĂM HỌC ${hocky?.nambatdau} - ${hocky?.namketthuc}`;
    worksheet.getCell('A6').value = `Lớp: ${lop?.tenlop} ${lop?.khoaK}`;

    worksheet.getCell('A7').value = "STT"
    worksheet.getCell('B7').value = "Họ và"
    worksheet.getCell('C7').value = "Tên"
    worksheet.getCell('D7').value = "Số thẻ sinh viên"
    worksheet.getCell('E7').value = "Điểm rèn luyện"
    worksheet.getCell('F7').value = "Xếp loại kết quả rèn luyện"
    worksheet.getCell('G7').value = "Ghi chú"


    worksheet.mergeCells('A1:C1');
    worksheet.mergeCells('A2:C2');
    worksheet.mergeCells('D1:G1');
    worksheet.mergeCells('D2:G2');
    worksheet.mergeCells('A3:C3');
    worksheet.mergeCells('A4:G4');
    worksheet.mergeCells('A5:G5');
    worksheet.mergeCells('A6:G6');

    worksheet.getRow(1).height = 30
    worksheet.getRow(2).height = 45
    worksheet.getRow(3).height = 25
    worksheet.getRow(4).height = 40
    worksheet.getRow(5).height = 25
    worksheet.getRow(6).height = 25;

    ['A1', 'A2', 'A3', 'A4', 'A5', 'A6', 'D1', 'D2'].forEach(cell => {
      worksheet.getCell(cell).style = {
        alignment: {
          vertical: 'middle',
          horizontal: 'center',
          wrapText: true
        },
        font: {
          name: 'Times New Roman',
          family: 2,
          bold: true,
          size: 13
        }
      }
    });

    worksheet.getCell('A4').style = {
      font: {
        name: 'Times New Roman',
        family: 2,
        bold: true,
        size: 16
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      },
    }

    worksheet.getCell('A5').style = {
      font: {
        name: 'Times New Roman',
        family: 2,
        bold: true,
        size: 16
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      },
    }

    worksheet.getCell('D2').style = {
      font: {
        name: 'Times New Roman',
        family: 2,
        underline: true,
        bold: true,
        size: 13
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      },
    };

    ['A', 'B', 'C', 'D', 'E', 'F', 'G'].forEach(col => {
      worksheet.getCell(`${col}${startSheetData}`).style = {
        font: {
          name: 'Times New Roman',
          size: 14,
          bold: true
        },
        alignment: ['B', 'C'].includes(col) ? { vertical: 'middle' } : {
          vertical: 'middle',
          horizontal: 'center',
          wrapText: true
        },
        border: {
          top: { style: 'thin', color: { argb: 'FF000000' } },
          left: { style: 'thin', color: { argb: 'FF000000' } },
          bottom: { style: 'thin', color: { argb: 'FF000000' } },
          right: { style: 'thin', color: { argb: 'FF000000' } }
        }
      }
    })

    data.forEach((d, index) => {
      worksheet.getRow(++startSheetData).height = 20
      worksheet.getCell(`A${startSheetData}`).value = index + 1
      worksheet.getCell(`B${startSheetData}`).value = d.hodem
      worksheet.getCell(`C${startSheetData}`).value = d.ten
      worksheet.getCell(`D${startSheetData}`).value = d.masv
      worksheet.getCell(`E${startSheetData}`).value = d.diem
      worksheet.getCell(`F${startSheetData}`).value = {
        formula: `=IF(E${startSheetData}>=90,"Xuất sắc",IF(E${startSheetData}>=80,"Tốt",IF(E${startSheetData}>=65,"Khá",IF(E${startSheetData}>=50,"Trung bình",IF(E${startSheetData}>=35,"Trung bình","Kém")))))`
      }
      worksheet.getCell(`G${startSheetData}`).value = '';

      ['A', 'B', 'C', 'D', 'E', 'F', 'G'].forEach(col => {
        worksheet.getCell(`${col}${startSheetData}`).style =
        {
          font: {
            name: 'Times New Roman',
            size: 14
          },
          alignment: ['B', 'C'].includes(col) ? { vertical: 'middle', } : {
            vertical: 'middle',
            horizontal: 'center',
            wrapText: true
          },
          border: {
            top: { style: 'thin', color: { argb: 'FF000000' } },
            left: { style: 'thin', color: { argb: 'FF000000' } },
            bottom: { style: 'thin', color: { argb: 'FF000000' } },
            right: { style: 'thin', color: { argb: 'FF000000' } }
          }
        }
      })
    });

    let endSheetData = startSheetData;

    ['B', 'C', 'D'].forEach(d => {
      [2, 3, 4, 5, 6, 7, 8, 9].forEach(d2 => {
        worksheet.getCell(`${d}${d2 + startSheetData}`).style = {
          font: {
            name: 'Times New Roman',
            size: 14
          },
          alignment: ['C', 'D'].includes(d) && d2 > 1 ? {
            vertical: 'middle',
            horizontal: 'center',
            wrapText: true
          } : { vertical: 'middle', },
		  numFmt: d == "D" ? "#,##0.00" : "",
          border: {
            top: { style: 'thin', color: { argb: 'FF000000' } },
            left: { style: 'thin', color: { argb: 'FF000000' } },
            bottom: { style: 'thin', color: { argb: 'FF000000' } },
            right: { style: 'thin', color: { argb: 'FF000000' } }
          }
        }
      })
    });

    worksheet.mergeCells(`A${++startSheetData}:G${startSheetData}`);
    worksheet.getCell(`A${startSheetData}`).value = {
      formula: `=CONCATENATE("(Tổng cộng danh sách có: ", COUNT(E8:E${endSheetData}), " sinh viên được đánh giá kết quả rèn luyện)")`
    }
    worksheet.getCell(`A${startSheetData}`).style = {
      font: {
        name: 'Times New Roman',
        size: 14
      },
    }
    worksheet.getCell(`A${++startSheetData}`).value = `Trong đó:`
    worksheet.mergeCells(`A${startSheetData}:G${startSheetData}`);
    worksheet.getCell(`A${startSheetData}`).style = {
      font: {
        name: 'Times New Roman',
        size: 14
      },
    }
    worksheet.getCell(`B${++startSheetData}`).value = `Xếp loại`
    worksheet.getCell(`C${startSheetData}`).value = `Số lượng sinh viên`
    worksheet.getCell(`D${startSheetData}`).value = `Chiếm tỷ lệ (%)`
    worksheet.getCell(`D${startSheetData}`).height = 35
    worksheet.getCell(`B${startSheetData}`).style = {
      font: {
        name: 'Times New Roman',
        bold: true,
        size: 14
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      },
      border: {
        top: { style: 'thin', color: { argb: 'FF000000' } },
        left: { style: 'thin', color: { argb: 'FF000000' } },
        bottom: { style: 'thin', color: { argb: 'FF000000' } },
        right: { style: 'thin', color: { argb: 'FF000000' } }
      }
    }
    worksheet.getCell(`C${startSheetData}`).style = {
      font: {
        name: 'Times New Roman',
        bold: true,
        size: 14
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      },
      border: {
        top: { style: 'thin', color: { argb: 'FF000000' } },
        left: { style: 'thin', color: { argb: 'FF000000' } },
        bottom: { style: 'thin', color: { argb: 'FF000000' } },
        right: { style: 'thin', color: { argb: 'FF000000' } }
      }
    }
    worksheet.getCell(`D${startSheetData}`).style = {
      font: {
        name: 'Times New Roman',
        bold: true,
        size: 14
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      },
      border: {
        top: { style: 'thin', color: { argb: 'FF000000' } },
        left: { style: 'thin', color: { argb: 'FF000000' } },
        bottom: { style: 'thin', color: { argb: 'FF000000' } },
        right: { style: 'thin', color: { argb: 'FF000000' } }
      }
    }

    worksheet.getCell(`B${++startSheetData}`).value = `Loại xuất sắc có`
    worksheet.getCell(`C${startSheetData}`).value = {
      formula: `=COUNTIF(E8:E${endSheetData},">=90")`
    }
    worksheet.getCell(`D${startSheetData}`).value = {
      formula: `=(COUNTIF(E8:E${endSheetData},">=90")/COUNTIF(E8:E${endSheetData},">=0"))*100`
    }

    worksheet.getCell(`B${++startSheetData}`).value = `Loại tốt có`
    worksheet.getCell(`C${startSheetData}`).value = {
      formula: `=COUNTIF(E8:E${endSheetData},">=80") - COUNTIF(E8:E${endSheetData},">=90")`
    }
    worksheet.getCell(`D${startSheetData}`).value = {
      formula: `=((COUNTIF(E8:E${endSheetData},">=80") - COUNTIF(E8:E${endSheetData},">=90"))/COUNTIF(E8:E${endSheetData},">=0"))*100`
    }

    worksheet.getCell(`B${++startSheetData}`).value = `Loại khá có`
    worksheet.getCell(`C${startSheetData}`).value = {
      formula: `=COUNTIF(E8:E${endSheetData},">=65") - COUNTIF(E8:E${endSheetData},">=80")`
    }
    worksheet.getCell(`D${startSheetData}`).value = {
      formula: `=((COUNTIF(E8:E${endSheetData},">=65") - COUNTIF(E8:E${endSheetData},">=80"))/COUNTIF(E8:E${endSheetData},">=0"))*100`
    }

    worksheet.getCell(`B${++startSheetData}`).value = `Loại trung bình có`
    worksheet.getCell(`C${startSheetData}`).value = {
      formula: `=COUNTIF(E8:E${endSheetData},">=50") - COUNTIF(E8:E${endSheetData},">=65")`
    }
    worksheet.getCell(`D${startSheetData}`).value = {
      formula: `=((COUNTIF(E8:E${endSheetData},">=50") - COUNTIF(E8:E${endSheetData},">=65"))/COUNTIF(E8:E${endSheetData},">=0"))*100`
    }

    worksheet.getCell(`B${++startSheetData}`).value = `Loại yếu có`
    worksheet.getCell(`C${startSheetData}`).value = {
      formula: `=COUNTIF(E8:E${endSheetData},">=35") - COUNTIF(E8:E${endSheetData},">=50")`
    }
    worksheet.getCell(`D${startSheetData}`).value = {
      formula: `=((COUNTIF(E8:E${endSheetData},">=35") - COUNTIF(E8:E${endSheetData},">=50"))/COUNTIF(E8:E${endSheetData},">=0"))*100`
    }
    worksheet.getCell(`B${++startSheetData}`).value = `Loại kém có`
    worksheet.getCell(`C${startSheetData}`).value = {
      formula: `=COUNTIF(E8:E${endSheetData},">=0") - COUNTIF(E8:E${endSheetData},">=35")`
    }
    worksheet.getCell(`D${startSheetData}`).value = {
      formula: `=((COUNTIF(E8:E${endSheetData},">=0") - COUNTIF(E8:E${endSheetData},">=35"))/COUNTIF(E8:E${endSheetData},">=0"))*100`
    }
	
	worksheet.getCell(`E${++startSheetData}`).value = `Đà Nẵng, ngày ${(new Date).getDate()} tháng ${(new Date).getMonth() + 1} năm  ${(new Date).getFullYear()}`
    worksheet.mergeCells(`E${startSheetData}:G${startSheetData}`)
    worksheet.getCell(`E${startSheetData}`).style = {
      font: {
        name: 'Times New Roman',
        size: 12,
        italic: true
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      }
    }
    worksheet.getCell(`A${++startSheetData}`).value = "Hội đồng cấp khoa"
    worksheet.getCell(`C${startSheetData}`).value = "Giảng viên chủ nhiệm \nhoặc cố vấn học tập"
    worksheet.getCell(`E${startSheetData}`).value = "Lớp trưởng"

    worksheet.getRow(startSheetData).height = 32

    worksheet.mergeCells(`A${startSheetData}:B${startSheetData}`)
    worksheet.mergeCells(`C${startSheetData}:D${startSheetData}`)
    worksheet.mergeCells(`E${startSheetData}:G${startSheetData}`)

    worksheet.getCell(`A${startSheetData}`).style = {
      font: {
        name: 'Times New Roman',
        size: 13,
        bold: true
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      }
    }
    worksheet.getCell(`C${startSheetData}`).style = {
      font: {
        name: 'Times New Roman',
        size: 13,
        bold: true
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      }
    }
    worksheet.getCell(`E${startSheetData}`).style = {
      font: {
        name: 'Times New Roman',
        size: 13,
        bold: true
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      }
    }
    
    worksheet.getCell(`A${++startSheetData}`).value = "(Ký ghi rõ họ tên)"
    worksheet.getCell(`C${startSheetData}`).value = "(Ký ghi rõ họ tên)"
    worksheet.getCell(`E${startSheetData}`).value = "(Ký ghi rõ họ tên)"

    worksheet.mergeCells(`A${startSheetData}:B${startSheetData}`)
    worksheet.mergeCells(`C${startSheetData}:D${startSheetData}`)
    worksheet.mergeCells(`E${startSheetData}:G${startSheetData}`)

    worksheet.getCell(`A${startSheetData}`).style = {
      font: {
        name: 'Times New Roman',
        size: 12,
        italic: true
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      }
    }

    worksheet.getCell(`C${startSheetData}`).style = {
      font: {
        name: 'Times New Roman',
        size: 12,
        italic: true
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      }
    }

    worksheet.getCell(`E${startSheetData}`).style = {
      font: {
        name: 'Times New Roman',
        size: 12,
        italic: true
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      }
    }
	
	startSheetData+=4
    worksheet.getCell(`C${startSheetData}`).value = `${gv?.chucdanh}. ${gv?.hodem} ${gv?.ten}`
    worksheet.getCell(`E${startSheetData}`).value = `${lt?.hodem} ${lt?.ten}`
    
    worksheet.getCell(`C${startSheetData}`).style = {
      font: {
        name: 'Times New Roman',
        size: 12
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      }
    }
    worksheet.getCell(`E${startSheetData}`).style = {
      font: {
        name: 'Times New Roman',
        size: 12
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      }
    }

    worksheet.mergeCells(`C${startSheetData}:D${startSheetData}`)
    worksheet.mergeCells(`E${startSheetData}:G${startSheetData}`)

    // ... merged cells are linked

    wb.xlsx
      .writeBuffer()
      .then(buffer => {
        const data = new Blob([buffer], { type: fileType });
        FileSaver.saveAs(data, `Bảng tổng hợp kết quả rèn luyện sinh viên [${lop?.tenlop}] học kỳ ${hocky?.hocky} năm học ${hocky?.nambatdau} - ${hocky?.namketthuc}` + fileExtension);
		cb(null)
      })
      .catch(error => {
        throw error;
		cb(error)
      })
 }
 
export const exportAllByKhoa = (input, cb) => {
	const { dataAll, dataKhoa, dataHocKy, dataGV } = input
    const mapKhoa = new Map()
    dataAll.forEach(d => {
      const mapItem = mapKhoa.get(d.khoa_id) || []
      mapItem.push(d)
      mapKhoa.set(d.khoa_id, mapItem)
    })
    dataKhoa.forEach(d => {
      exportKhoaItem(d, mapKhoa.get(d.id) || [], dataHocKy, dataGV)
    })
  }

 const exportKhoaItem = async (khoa, data, hocky, dataGV) => {
    const phutrachKhoa = `${khoa?.chucdanh}. ${khoa?.hodem} ${khoa?.ten}`
    const nguoiLap = `${dataGV?.hodem} ${dataGV?.ten}`
    const hocKy = `${numberToLM(hocky?.hocky)} NĂM HỌC ${hocky?.nambatdau} - ${hocky?.namketthuc}`
    let startSheetData = 7;
    //data.sort((a, b) => a.tenlop.toUpperCase() > b.tenlop.toUpperCase() ? 1 : -1)
    const wb = new ExcelJS.Workbook();

    const wsTH = wb.addWorksheet('TH LOP')

    const mapLop = new Map(data.map(d => [d.tenlop, d.tenlop]))

    wsTH.getColumn('A').width = 10
    wsTH.getColumn('B').width = 10
    wsTH.getColumn('C').width = 20
    wsTH.getColumn('D').width = 10.5
    wsTH.getColumn('E').width = 10.5
    wsTH.getColumn('F').width = 10.5
    wsTH.getColumn('G').width = 10.5
    wsTH.getColumn('H').width = 10.5
    wsTH.getColumn('I').width = 10.5
    wsTH.getColumn('J').width = 10.5
    wsTH.getColumn('K').width = 10.5
    wsTH.getColumn('L').width = 10.5
    wsTH.getColumn('M').width = 10.5
    wsTH.getColumn('N').width = 10.5
    wsTH.getColumn('O').width = 10.5

    wsTH.getCell('A1').value = 'TRƯỜNG ĐẠI HỌC CÔNG NGHỆ THÔNG TIN\nVÀ TRUYỀN THÔNG VIỆT - HÀN';
    wsTH.getCell('A2').value = `${khoa.tenKhoa}`.toUpperCase();
    wsTH.getCell('H1').value = {
      richText: [
        { font: { size: 13, bold: true, name: 'Times New Roman'}, text: `CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM\n` },
        {
          font: { bold: true, size: 13, underline: true, name: 'Times New Roman' },
          text: `Độc lập - Tự do - Hạnh phúc`,
        },
      ],

    };
    wsTH.getCell('H3').value = `Đà Nẵng, ngày ${(new Date).getDate()} tháng ${(new Date).getMonth() + 1} năm ${(new Date).getFullYear()}`
    wsTH.getCell('A5').value = 'BẢNG TỔNG HỢP THEO LỚP KẾT QUẢ RÈN LUYỆN SINH VIÊN HỆ ĐẠI HỌC';
    wsTH.getCell('A6').value = `HỌC KỲ ${hocKy}`;

    wsTH.getCell('A7').value = "STT"
    wsTH.getCell('B7').value = "Tên lớp"
    wsTH.getCell('C7').value = "Tổng SV"
    wsTH.getCell('C8').value = "Đánh giá KQRL"
    wsTH.getCell('D7').value = "Xuất sắc"
    wsTH.getCell('D8').value = "Số lượng"
    wsTH.getCell('E8').value = "Tỷ lệ"
    wsTH.getCell('F7').value = "Tốt"
    wsTH.getCell('F8').value = "Số lượng"
    wsTH.getCell('G8').value = "Tỷ lệ"
    wsTH.getCell('H7').value = "Khá"
    wsTH.getCell('H8').value = "Số lượng"
    wsTH.getCell('I8').value = "Tỷ lệ"
    wsTH.getCell('J7').value = "Trung bình"
    wsTH.getCell('J8').value = "Số lượng"
    wsTH.getCell('K8').value = "Tỷ lệ"
    wsTH.getCell('L7').value = "Yếu"
    wsTH.getCell('L8').value = "Số lượng"
    wsTH.getCell('M8').value = "Tỷ lệ"
    wsTH.getCell('N7').value = "Kém"
    wsTH.getCell('N8').value = "Số lượng"
    wsTH.getCell('O8').value = "Tỷ lệ"


    wsTH.mergeCells('A1:G1');
    wsTH.mergeCells('A2:G2');
    wsTH.mergeCells('H1:O1');
    wsTH.mergeCells('H3:O3');
    wsTH.mergeCells('A5:O5');
    wsTH.mergeCells('A6:O6');


    wsTH.mergeCells('A7:A8');
    wsTH.mergeCells('B7:B8');
    wsTH.mergeCells('D7:E7');
    wsTH.mergeCells('F7:G7');
    wsTH.mergeCells('H7:I7');
    wsTH.mergeCells('J7:K7');
    wsTH.mergeCells('L7:M7');
    wsTH.mergeCells('N7:O7');


    wsTH.getRow(1).height = 45
    wsTH.getRow(5).height = 40
    wsTH.getRow(6).height = 25;

    ['A1', 'A2', 'A3', 'A4', 'A5', 'A6', 'H1', 'H3'].forEach(cell => {
      wsTH.getCell(cell).style = {
        alignment: {
          vertical: 'middle',
          horizontal: 'center',
          wrapText: true
        },
        font: {
          name: 'Times New Roman',
          bold: true,
          size: 13
        }
      }
    });

    wsTH.getCell('A5').style = {
      font: {
        name: 'Times New Roman',
        family: 2,
        bold: true,
        size: 16
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      },
    };

    wsTH.getCell('H3').style = {
      font: {
        name: 'Times New Roman',
        size: 13,
        italic: true
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      },
    };

    ['A', 'B', 'C', 'D', 'E', 'F', 'H', 'G', 'I', 'J', 'L', 'K', 'M', 'N', 'O'].forEach(col => {
      wsTH.getCell(`${col}7`).style = {
        font: {
          name: 'Times New Roman',
          bold: true,
          size: 13
        },
        alignment: {
          vertical: 'middle',
          horizontal: 'center',
          wrapText: true
        },
        border: {
          top: { style: 'thin', color: { argb: 'FF000000' } },
          left: { style: 'thin', color: { argb: 'FF000000' } },
          bottom: { style: 'thin', color: { argb: 'FF000000' } },
          right: { style: 'thin', color: { argb: 'FF000000' } }
        }
      }
      wsTH.getCell(`${col}8`).style = {
        font: {
          name: 'Times New Roman',
          bold: true,
          size: 13
        },
        alignment: {
          vertical: 'middle',
          horizontal: 'center',
          wrapText: true
        },
        border: {
          top: { style: 'thin', color: { argb: 'FF000000' } },
          left: { style: 'thin', color: { argb: 'FF000000' } },
          bottom: { style: 'thin', color: { argb: 'FF000000' } },
          right: { style: 'thin', color: { argb: 'FF000000' } }
        }
      }
      wsTH.getRow(7).height = 22
      wsTH.getRow(8).height = 22
    })
    

    let startTH = 8, indexTH = 0, endData = 7 + data.length
    mapLop.forEach((value, key) => {
      wsTH.getRow(++startTH).height = 20
      wsTH.getCell(`A${startTH}`).value = ++indexTH
      wsTH.getCell(`B${startTH}`).value = key
      wsTH.getCell(`C${startTH}`).value = {
        formula: `=D${startTH}+F${startTH}+H${startTH}+J${startTH}+L${startTH}+N${startTH}`
      }
      wsTH.getCell(`D${startTH}`).value = {
        formula: `=COUNTIFS('DS KEM (BB)'!F8:F${endData},D7, 'DS KEM (BB)'!G8:G${endData},B${startTH})`
      }
      wsTH.getCell(`E${startTH}`).value = {
        formula: `=D${startTH}/IF(C${startTH} < 1, 1, C${startTH})`,
        numFmt: "#,##0.00%",
      }
      wsTH.getCell(`F${startTH}`).value = {
        formula: `=COUNTIFS('DS KEM (BB)'!F8:F${endData},F7, 'DS KEM (BB)'!G8:G${endData},B${startTH})`,
      }
      wsTH.getCell(`G${startTH}`).value = {
        formula: `=F${startTH}/IF(C${startTH} < 1, 1, C${startTH})`,
        numFmt: "#,##0.00%",
      }
      wsTH.getCell(`H${startTH}`).value = {
        formula: `=COUNTIFS('DS KEM (BB)'!F8:F${endData},H7, 'DS KEM (BB)'!G8:G${endData},B${startTH})`
      }
      wsTH.getCell(`I${startTH}`).value = {
        formula: `=H${startTH}/IF(C${startTH} < 1, 1, C${startTH})`,
        numFmt: "#,##0.00%",
      }
      wsTH.getCell(`J${startTH}`).value = {
        formula: `=COUNTIFS('DS KEM (BB)'!F8:F${endData},J7, 'DS KEM (BB)'!G8:G${endData},B${startTH})`
      }
      wsTH.getCell(`K${startTH}`).value = {
        formula: `=J${startTH}/IF(C${startTH} < 1, 1, C${startTH})`,
        numFmt: "#,##0.00%",
      }
      wsTH.getCell(`L${startTH}`).value = {
        formula: `=COUNTIFS('DS KEM (BB)'!F8:F${endData},L7, 'DS KEM (BB)'!G8:G${endData},B${startTH})`
      }
      wsTH.getCell(`M${startTH}`).value = {
        formula: `=L${startTH}/IF(C${startTH} < 1, 1, C${startTH})`,
        numFmt: "#,##0.00%",
      }
      wsTH.getCell(`N${startTH}`).value = {
        formula: `=COUNTIFS('DS KEM (BB)'!F8:F${endData},N7, 'DS KEM (BB)'!G8:G${endData},B${startTH})`
      }
      wsTH.getCell(`O${startTH}`).value = {
        formula: `=N${startTH}/IF(C${startTH} < 1, 1, C${startTH})`,
        numFmt: "#,##0.00%",
      };
      ['A', 'B', 'C', 'D', 'E', 'F', 'H', 'G', 'I', 'J', 'L', 'K', 'M', 'N', 'O'].forEach(d => {
        wsTH.getCell(`${d}${startTH}`).style = {
          font: {
            name: 'Times New Roman',
            size: 13
          },
          alignment: {
            vertical: 'middle',
            horizontal: 'center',
            wrapText: true
          },
          numFmt: ['E', 'G', 'I', 'K', 'M', 'O'].includes(d) ? "#,##0.0%" : '',
          border: {
            top: { style: 'thin', color: { argb: 'FF000000' } },
            left: { style: 'thin', color: { argb: 'FF000000' } },
            bottom: { style: 'thin', color: { argb: 'FF000000' } },
            right: { style: 'thin', color: { argb: 'FF000000' } }
          }
        }
      });
      wsTH.getRow(startTH).height = 25
    })
    wsTH.getCell(`A${++startTH}`).value = 'Tổng cộng'
    wsTH.getCell(`A${startTH}`).style = {
      font: {
        name: 'Times New Roman',
        size: 13,
        bold: true
      },
      alignment: {
        horizontal: 'center',
        wrapText: true
      },
      border: {
        top: { style: 'thin', color: { argb: 'FF000000' } },
        left: { style: 'thin', color: { argb: 'FF000000' } },
        bottom: { style: 'thin', color: { argb: 'FF000000' } },
        right: { style: 'thin', color: { argb: 'FF000000' } }
      }
    }
    wsTH.mergeCells(`A${startTH}:B${startTH}`);
    wsTH.getCell(`C${startTH}`).value = {
      formula: `=SUM(C${startTH-mapLop.size}:C${startTH-1})`
    };
    wsTH.getCell(`D${startTH}`).value = {
      formula: `=SUM(D${startTH-mapLop.size}:D${startTH-1})`
    }
    wsTH.getCell(`E${startTH}`).value = {
      formula: `=D${startTH}/IF(C${startTH} < 1, 1, C${startTH})`,
      numFmt: "#,##0.00%",
    }
    wsTH.getCell(`F${startTH}`).value = {
      formula: `=SUM(F${startTH-mapLop.size}:F${startTH-1})`
    }
    wsTH.getCell(`G${startTH}`).value = {
      formula: `=F${startTH}/IF(C${startTH} < 1, 1, C${startTH})`,
      numFmt: "#,##0.00%",
    }
    wsTH.getCell(`H${startTH}`).value = {
      formula: `=SUM(H${startTH-mapLop.size}:H${startTH-1})`
    }
    wsTH.getCell(`I${startTH}`).value = {
      formula: `=H${startTH}/IF(C${startTH} < 1, 1, C${startTH})`,
      numFmt: "#,##0.00%",
    }
    wsTH.getCell(`J${startTH}`).value = {
      formula: `=SUM(J${startTH-mapLop.size}:J${startTH-1})`
    }
    wsTH.getCell(`K${startTH}`).value = {
      formula: `=J${startTH}/IF(C${startTH} < 1, 1, C${startTH})`,
      numFmt: "#,##0.00%",
    }
    wsTH.getCell(`L${startTH}`).value = {
      formula: `=SUM(L${startTH-mapLop.size}:L${startTH-1})`
    }
    wsTH.getCell(`M${startTH}`).value = {
      formula: `=L${startTH}/IF(C${startTH} < 1, 1, C${startTH})`,
      numFmt: "#,##0.00%",
    }
    wsTH.getCell(`N${startTH}`).value = {
      formula: `=SUM(N${startTH-mapLop.size}:N${startTH-1})`
    };

    wsTH.getCell(`O${startTH}`).value = {
      formula: `=N${startTH}/IF(C${startTH} < 1, 1, C${startTH})`,
      numFmt: "#,##0.00%",
    };

    ['C', 'D', 'E', 'F', 'H', 'G', 'I', 'J', 'L', 'K', 'M', 'N', 'O'].forEach(d => {
      
      wsTH.getCell(`${d}${startTH}`).style = {
        font: {
          name: 'Times New Roman',
          size: 13,
          bold: true
        },
        alignment: {
          vertical: 'middle',
          horizontal: 'center',
          wrapText: true
        },
        numFmt: ['E', 'G', 'I', 'K', 'M', 'O'].includes(d) ? "#,##0.0%" : '',
        border: {
          top: { style: 'thin', color: { argb: 'FF000000' } },
          left: { style: 'thin', color: { argb: 'FF000000' } },
          bottom: { style: 'thin', color: { argb: 'FF000000' } },
          right: { style: 'thin', color: { argb: 'FF000000' } }
        }
      }
    });

    startTH+=2
    wsTH.getCell(`A${startTH}`).value = 'NGƯỜI LẬP BẢNG'
    wsTH.getCell(`K${startTH}`).value = 'LÃNH ĐẠO PHỤ TRÁCH KHOA'
    wsTH.mergeCells(`A${startTH}:E${startTH}`)
    wsTH.mergeCells(`K${startTH}:O${startTH}`)
    wsTH.getCell(`A${startTH}`).style = {
      font: {
        name: 'Times New Roman',
        size: 13,
        bold: true
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      },
    }
    wsTH.getCell(`K${startTH}`).style = {
      font: {
        name: 'Times New Roman',
        size: 13,
        bold: true
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      },
    }
    startTH+=6
    wsTH.getCell(`A${startTH}`).value = nguoiLap;
    wsTH.getCell(`K${startTH}`).value = phutrachKhoa
    wsTH.mergeCells(`A${startTH}:E${startTH}`)
    wsTH.mergeCells(`K${startTH}:O${startTH}`)
    wsTH.getCell(`A${startTH}`).style = {
      font: {
        name: 'Times New Roman',
        size: 13,
        bold: true
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      },
    }
    wsTH.getCell(`K${startTH}`).style = {
      font: {
        name: 'Times New Roman',
        size: 13,
        bold: true
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      },
    }
    ///-------------------------------------------------


    const worksheet = wb.addWorksheet('DS KEM (BB)');

    worksheet.getColumn('A').width = 10
    worksheet.getColumn('B').width = 34
    worksheet.getColumn('C').width = 16
    worksheet.getColumn('D').width = 20
    worksheet.getColumn('E').width = 20
    worksheet.getColumn('F').width = 20
    worksheet.getColumn('G').width = 20

    worksheet.getCell('A1').value = 'ĐẠI HỌC ĐÀ NẴNG';
    worksheet.getCell('A2').value = 'TRƯỜNG ĐẠI HỌC CÔNG NGHỆ THÔNG TIN\nVÀ TRUYỀN THÔNG VIỆT - HÀN';
    worksheet.getCell('D1').value = 'CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM';
    worksheet.getCell('D2').value = 'Độc lập - Tự do - Hạnh phúc';
    worksheet.getCell('A3').value = `${khoa.tenKhoa}`.toUpperCase();
    worksheet.getCell('A4').value = 'BẢNG TỔNG HỢP KẾT QUẢ RÈN LUYỆN CỦA SINH VIÊN';
    worksheet.getCell('A5').value = `HỌC KỲ ${hocKy}`;
    worksheet.getCell('A6').value = '';

    worksheet.getCell('A7').value = "STT"
    worksheet.getCell('B7').value = "Họ và"
    worksheet.getCell('C7').value = "Tên"
    worksheet.getCell('D7').value = "Số thẻ sinh viên"
    worksheet.getCell('E7').value = "Điểm rèn luyện"
    worksheet.getCell('F7').value = "Xếp loại kết quả rèn luyện"
    worksheet.getCell('G7').value = "Ghi chú"


    worksheet.mergeCells('A1:C1');
    worksheet.mergeCells('A2:C2');
    worksheet.mergeCells('D1:G1');
    worksheet.mergeCells('D2:G2');
    worksheet.mergeCells('A3:C3');
    worksheet.mergeCells('A4:G4');
    worksheet.mergeCells('A5:G5');
    worksheet.mergeCells('A6:G6');

    worksheet.getRow(1).height = 30
    worksheet.getRow(2).height = 45
    worksheet.getRow(3).height = 25
    worksheet.getRow(4).height = 40
    worksheet.getRow(5).height = 25
    worksheet.getRow(6).height = 25;

    ['A1', 'A2', 'A3', 'A4', 'A5', 'A6', 'D1', 'D2'].forEach(cell => {
      worksheet.getCell(cell).style = {
        alignment: {
          vertical: 'middle',
          horizontal: 'center',
          wrapText: true
        },
        font: {
          name: 'Times New Roman',
          family: 2,
          bold: true,
          size: 13
        }
      }
    });

    worksheet.getCell('A4').style = {
      font: {
        name: 'Times New Roman',
        family: 2,
        bold: true,
        size: 16
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      },
    }

    worksheet.getCell('A5').style = {
      font: {
        name: 'Times New Roman',
        family: 2,
        bold: true,
        size: 16
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      },
    }

    worksheet.getCell('D2').style = {
      font: {
        name: 'Times New Roman',
        family: 2,
        underline: true,
        bold: true,
        size: 13
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      },
    };

    ['A', 'B', 'C', 'D', 'E', 'F', 'G'].forEach(col => {
      worksheet.getCell(`${col}${startSheetData}`).style = {
        font: {
          name: 'Times New Roman',
          size: 14,
          bold: true
        },
        alignment: ['B', 'C'].includes(col) ? { vertical: 'middle' } : {
          vertical: 'middle',
          horizontal: 'center',
          wrapText: true
        },
        border: {
          top: { style: 'thin', color: { argb: 'FF000000' } },
          left: { style: 'thin', color: { argb: 'FF000000' } },
          bottom: { style: 'thin', color: { argb: 'FF000000' } },
          right: { style: 'thin', color: { argb: 'FF000000' } }
        }
      }
    })

    data.forEach((d, index) => {
      worksheet.getRow(++startSheetData).height = 20
      worksheet.getCell(`A${startSheetData}`).value = index + 1
      worksheet.getCell(`B${startSheetData}`).value = d.hodem
      worksheet.getCell(`C${startSheetData}`).value = d.ten
      worksheet.getCell(`D${startSheetData}`).value = d.masv
      worksheet.getCell(`E${startSheetData}`).value = d.diem
      worksheet.getCell(`F${startSheetData}`).value = {
        formula: `=IF(E${startSheetData}>=90,"Xuất sắc",IF(E${startSheetData}>=80,"Tốt",IF(E${startSheetData}>=65,"Khá",IF(E${startSheetData}>=50,"Trung bình",IF(E${startSheetData}>=35,"Yếu","Kém")))))`
      }
      worksheet.getCell(`G${startSheetData}`).value = d.tenlop;

      ['A', 'B', 'C', 'D', 'E', 'F', 'G'].forEach(col => {
        worksheet.getCell(`${col}${startSheetData}`).style =
        {
          font: {
            name: 'Times New Roman',
            size: 14
          },
          alignment: ['B', 'C'].includes(col) ? { vertical: 'middle', } : {
            vertical: 'middle',
            horizontal: 'center',
            wrapText: true
          },
          border: {
            top: { style: 'thin', color: { argb: 'FF000000' } },
            left: { style: 'thin', color: { argb: 'FF000000' } },
            bottom: { style: 'thin', color: { argb: 'FF000000' } },
            right: { style: 'thin', color: { argb: 'FF000000' } }
          }
        }
      })
    });

    let endSheetData = startSheetData;

    ['B', 'C', 'D'].forEach(d => {
      [2, 3, 4, 5, 6, 7, 8, 9].forEach(d2 => {
        worksheet.getCell(`${d}${d2 + startSheetData}`).style = {
          font: {
            name: 'Times New Roman',
            size: 14
          },
          alignment: ['C', 'D'].includes(d) && d2 > 1 ? {
            vertical: 'middle',
            horizontal: 'center',
            wrapText: true
          } : { vertical: 'middle', },
          numFmt: d == 'D' ? "#,##0.00": '',
          border: {
            top: { style: 'thin', color: { argb: 'FF000000' } },
            left: { style: 'thin', color: { argb: 'FF000000' } },
            bottom: { style: 'thin', color: { argb: 'FF000000' } },
            right: { style: 'thin', color: { argb: 'FF000000' } }
          }
        }
      })
    });

    worksheet.mergeCells(`A${++startSheetData}:G${startSheetData}`);
    worksheet.getCell(`A${startSheetData}`).value = {
      formula: `=CONCATENATE("(Tổng cộng danh sách có: ", COUNT(E8:E${endSheetData}), " sinh viên được đánh giá kết quả rèn luyện)")`
    }
    worksheet.getCell(`A${startSheetData}`).style = {
      font: {
        name: 'Times New Roman',
        size: 14
      },
    }
    worksheet.getCell(`A${++startSheetData}`).value = `Trong đó:`
    worksheet.mergeCells(`A${startSheetData}:G${startSheetData}`);
    worksheet.getCell(`A${startSheetData}`).style = {
      font: {
        name: 'Times New Roman',
        size: 14
      },
    }
    worksheet.getCell(`B${++startSheetData}`).value = `Xếp loại`
    worksheet.getCell(`C${startSheetData}`).value = `Số lượng sinh viên`
    worksheet.getCell(`D${startSheetData}`).value = `Chiếm tỷ lệ (%)`
    worksheet.getCell(`D${startSheetData}`).height = 35
    worksheet.getCell(`B${startSheetData}`).style = {
      font: {
        name: 'Times New Roman',
        bold: true,
        size: 14
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      },
      border: {
        top: { style: 'thin', color: { argb: 'FF000000' } },
        left: { style: 'thin', color: { argb: 'FF000000' } },
        bottom: { style: 'thin', color: { argb: 'FF000000' } },
        right: { style: 'thin', color: { argb: 'FF000000' } }
      }
    }
    worksheet.getCell(`C${startSheetData}`).style = {
      font: {
        name: 'Times New Roman',
        bold: true,
        size: 14
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      },
      border: {
        top: { style: 'thin', color: { argb: 'FF000000' } },
        left: { style: 'thin', color: { argb: 'FF000000' } },
        bottom: { style: 'thin', color: { argb: 'FF000000' } },
        right: { style: 'thin', color: { argb: 'FF000000' } }
      }
    }
    worksheet.getCell(`D${startSheetData}`).style = {
      font: {
        name: 'Times New Roman',
        bold: true,
        size: 14
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      },
      border: {
        top: { style: 'thin', color: { argb: 'FF000000' } },
        left: { style: 'thin', color: { argb: 'FF000000' } },
        bottom: { style: 'thin', color: { argb: 'FF000000' } },
        right: { style: 'thin', color: { argb: 'FF000000' } }
      }
    }

    worksheet.getCell(`B${++startSheetData}`).value = `Loại xuất sắc có`
    worksheet.getCell(`C${startSheetData}`).value = {
      formula: `=COUNTIF(E8:E${endSheetData},">=90")`
    }
    worksheet.getCell(`D${startSheetData}`).value = {
      formula: `=(C${startSheetData}/COUNTIF(E8:E${endSheetData},">=0"))*100`
    }

    worksheet.getCell(`B${++startSheetData}`).value = `Loại tốt có`
    worksheet.getCell(`C${startSheetData}`).value = {
      formula: `=COUNTIF(E8:E${endSheetData},">=80") - COUNTIF(E8:E${endSheetData},">=90")`
    }
    worksheet.getCell(`D${startSheetData}`).value = {
      formula: `=(C${startSheetData}/COUNTIF(E8:E${endSheetData},">=0"))*100`
    }

    worksheet.getCell(`B${++startSheetData}`).value = `Loại khá có`
    worksheet.getCell(`C${startSheetData}`).value = {
      formula: `=COUNTIF(E8:E${endSheetData},">=65") - COUNTIF(E8:E${endSheetData},">=80")`
    }
    worksheet.getCell(`D${startSheetData}`).value = {
      formula: `=(C${startSheetData}/COUNTIF(E8:E${endSheetData},">=0"))*100`
    }

    worksheet.getCell(`B${++startSheetData}`).value = `Loại trung bình có`
    worksheet.getCell(`C${startSheetData}`).value = {
      formula: `=COUNTIF(E8:E${endSheetData},">=50") - COUNTIF(E8:E${endSheetData},">=65")`
    }
    worksheet.getCell(`D${startSheetData}`).value = {
      formula: `=(C${startSheetData}/COUNTIF(E8:E${endSheetData},">=0"))*100`
    }

    worksheet.getCell(`B${++startSheetData}`).value = `Loại yếu có`
    worksheet.getCell(`C${startSheetData}`).value = {
      formula: `=COUNTIF(E8:E${endSheetData},">=35") - COUNTIF(E8:E${endSheetData},">=50")`
    }
    worksheet.getCell(`D${startSheetData}`).value = {
      formula: `=(C${startSheetData}/COUNTIF(E8:E${endSheetData},">=0"))*100`
    }
    worksheet.getCell(`B${++startSheetData}`).value = `Loại kém có`
    worksheet.getCell(`C${startSheetData}`).value = {
      formula: `=COUNTIF(E8:E${endSheetData},">=0") - COUNTIF(E8:E${endSheetData},">=35")`
    }
    worksheet.getCell(`D${startSheetData}`).value = {
      formula: `=(C${startSheetData}/COUNTIF(E8:E${endSheetData},">=0"))*100`
    }
    worksheet.getCell(`B${++startSheetData}`).value = `Tổng`
    worksheet.getCell(`C${startSheetData}`).value = {
      formula: `=SUM(C${startSheetData-6}:C${startSheetData-1})`
    }
    worksheet.getCell(`D${startSheetData}`).value = {
      formula: `=SUM(D${startSheetData-6}:D${startSheetData-1})`
    }
    worksheet.getCell(`B${startSheetData}`).style = {
      font: {
        name: 'Times New Roman',
        bold: true,
        size: 14
      },
      alignment: {
        // vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      },
      border: {
        top: { style: 'thin', color: { argb: 'FF000000' } },
        left: { style: 'thin', color: { argb: 'FF000000' } },
        bottom: { style: 'thin', color: { argb: 'FF000000' } },
        right: { style: 'thin', color: { argb: 'FF000000' } }
      }
    }
    worksheet.getCell(`C${startSheetData}`).style = {
      font: {
        name: 'Times New Roman',
        bold: true,
        size: 14
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      },
      border: {
        top: { style: 'thin', color: { argb: 'FF000000' } },
        left: { style: 'thin', color: { argb: 'FF000000' } },
        bottom: { style: 'thin', color: { argb: 'FF000000' } },
        right: { style: 'thin', color: { argb: 'FF000000' } }
      }
    }
    worksheet.getCell(`D${startSheetData}`).style = {
      font: {
        name: 'Times New Roman',
        bold: true,
        size: 14
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      },
      border: {
        top: { style: 'thin', color: { argb: 'FF000000' } },
        left: { style: 'thin', color: { argb: 'FF000000' } },
        bottom: { style: 'thin', color: { argb: 'FF000000' } },
        right: { style: 'thin', color: { argb: 'FF000000' } }
      }
    }


    worksheet.getCell(`E${++startSheetData}`).value = `Đà Nẵng, ngày ${(new Date).getDate()} tháng ${(new Date).getMonth() + 1} năm ${(new Date).getFullYear()}`
    worksheet.mergeCells(`E${startSheetData}:G${startSheetData}`)
    worksheet.getCell(`E${startSheetData}`).style = {
      font: {
        name: 'Times New Roman',
        size: 12,
        italic: true
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      }
    }
    worksheet.getCell(`A${++startSheetData}`).value = "NGƯỜI LẬP BẢNG"
    worksheet.getCell(`E${startSheetData}`).value = "LÃNH ĐẠO PHỤ TRÁCH KHOA "

    worksheet.mergeCells(`A${startSheetData}:C${startSheetData}`)
    worksheet.mergeCells(`E${startSheetData}:G${startSheetData}`)

    worksheet.getCell(`A${startSheetData}`).style = {
      font: {
        name: 'Times New Roman',
        size: 13,
        bold: true
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      }
    }
    worksheet.getCell(`E${startSheetData}`).style = {
      font: {
        name: 'Times New Roman',
        size: 13,
        bold: true
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      }
    }

    startSheetData+=5
    worksheet.getCell(`A${startSheetData}`).value = nguoiLap;
    worksheet.getCell(`E${startSheetData}`).value = phutrachKhoa;

    worksheet.getCell(`A${startSheetData}`).style = {
      font: {
        name: 'Times New Roman',
        size: 12
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      }
    }
    worksheet.getCell(`E${startSheetData}`).style = {
      font: {
        name: 'Times New Roman',
        size: 12
      },
      alignment: {
        vertical: 'middle',
        horizontal: 'center',
        wrapText: true
      }
    }

    worksheet.mergeCells(`A${startSheetData}:C${startSheetData}`)
    worksheet.mergeCells(`E${startSheetData}:G${startSheetData}`)

    wb.xlsx
      .writeBuffer()
      .then(buffer => {
        const data = new Blob([buffer], { type: fileType });
        FileSaver.saveAs(data, `TH-KQRL-HK${numberToLM(hocky?.hocky)}-${hocky?.nambatdau}-${hocky?.namketthuc}-${khoa.tenKhoa}_${Date.now()}` + fileExtension);
      })
      .catch(error => {
        throw error;
      })

  }