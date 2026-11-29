import * as FileSaver from 'file-saver';
const ExcelJS = require('exceljs')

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

export const handleExport = (data, lop, hocky) => {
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
    worksheet.getCell('A5').value = `HỌC KỲ ${numberToLM(hocky->hocky)} NĂM HỌC ${hocky?.nambatdau} - ${hocky?.namketthuc}`;
    worksheet.getCell('A6').value = `Lớp: ${lop?.tenlop} Khóa ${lop?.khoaK}`;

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

    // ... merged cells are linked

    wb.xlsx
      .writeBuffer()
      .then(buffer => {
        const data = new Blob([buffer], { type: fileType });
        FileSaver.saveAs(data, `test_${Date.now()}` + fileExtension);
      })
      .catch(error => {
        throw error;
      })
 }