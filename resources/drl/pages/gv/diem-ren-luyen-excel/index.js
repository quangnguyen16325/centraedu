import { Col, notification, Row, Button, Table, Space, Tooltip, Badge, Select } from "antd";
import React, { useReducer, useEffect, useCallback, useRef, useMemo, useState } from "react";
import LayoutWrapper from "../../../components/LayoutWrapper";
import { exportAllByKhoa } from "../../../utils";
import * as GVAPI from "../../../API/GVAPI";

const { Option } = Select

const GVDRL = () => {

    const [loadingExport, setLoadingExport] = useState(false)
	const [khoa, setKhoa] = useState(1)
    const [dotDanhGia, setDotDanhGia] = useState(null)
    const [khoas, setKhoas] = useState([])
    const [dotDanhGias, setDotDanhGias] = useState([])

    useEffect(() => {
        GVAPI.getKhoa().then(res => setKhoas(res?.data || []))
        GVAPI.getDotDanhGia().then(res => {
            const hienhanh = (res?.data || []).find(d => d.hienhanh)?.id || null
            setDotDanhGia(hienhanh);
            setDotDanhGias(res?.data || [])
        })
    }, [])

    const handleChange = (value) => {
        console.log(value)
        setKhoa(value)
    }

    const handleChangeDotDanhGia = (value) => {
        console.log(value)
        setDotDanhGia(value)
    }

	
	const exportExcel = async () => {
		setLoadingExport(true)
		GVAPI.getDiemTH ({
			khoa,
            dotdanhgia: dotDanhGia
		}).then(data => {
			exportAllByKhoa(data?.data, (error) => {
				console.log("xong")
			})
		}).finally(() => setLoadingExport(false))		
	}

    return (
        <LayoutWrapper className='danh-gia-page'>
            <Row className='bg-white p-3 content'>
                <Col span={9}>
                    <Select 
                        defaultValue={1} 
                        style={{ width: 300 }} 
                        onChange={handleChange}
                        placeholder='Chọn khoa'
                    >
                      {
                        //<Option value={k.id} key={k.id}>{k.tenKhoa}</Option>
                        khoas.map(k => (
                            <Option value={k.id} key={k.id}>{k.tenKhoa}</Option>
                        ))
                      }                     
                    </Select>
                </Col>
                <Col span={5}>
                    <Select
                        value={dotDanhGia}
                        placeholder='Chọn đợt đánh giá'
                        style={{ width: 170 }}
                        onChange={handleChangeDotDanhGia} 
                    >
                      {
                        dotDanhGias.map(k => (
                            <Option value={k.id} key={k.id}>{`HK ${k.hocky} ${k.nambatdau} - ${k.namketthuc}`}</Option>
                        ))
                      }                     
                    </Select>
                </Col>
                <Col span={4}>
                    <Button type="primary" onClick={exportExcel} loading={loadingExport}>Xuất file</Button>
                </Col>
            </Row>
        </LayoutWrapper>
    )
};

export default GVDRL
