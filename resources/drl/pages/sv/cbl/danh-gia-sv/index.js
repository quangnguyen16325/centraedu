import { Col, notification, Row, Button, Select, Popover, message } from "antd";
import React, { useReducer, useEffect, useCallback, useRef } from "react";
import LayoutWrapper from "../../../../components/LayoutWrapper";
import TableDanhGia from "../../../../components/TableDanhGia";
import * as DanhGiaAPI from "../../../../API/DanhGiaAPI";
import { reducer, toUnsigned } from "../../../../utils";
import { axios } from "../../../../config";
import { useListSinhVien } from "../../../..";
import { useHistory, useParams } from "react-router-dom";
import { LeftCircleOutlined, RightCircleOutlined } from "@ant-design/icons";
import ModalGhiChu from "../../../../components/ModalGhiChu";

const { Option } = Select

const imageContent = (masv) => {
	return () => (
		<div class="profile_pic">
			<img style="max-height:100px; margin: 0" src={`https://cdn.vku-udn.edu.vn/daotao/sinhvien/${masv}.jpg`} alt={`${masv}.jpg`} class="img-circle profile_img"/>
		</div>
	)
}

const SVDanhGia = () => {


    const [state, setState] = useReducer(reducer, {
        tree: [],
        dotDanhGia: null,
        sinhVien: null,
        loading: false
    });
    const { idSV } = useParams()
    const history = useHistory()
    const { gotoSV, current, next, prev, dsSinhViens } = useListSinhVien();

    const refTableDanhGia = useRef(null)
    const refModalGhiChu = useRef(null)

    useEffect(() => {
        if (!idSV) return
        gotoSV(idSV)
        loadData(idSV)
    }, [idSV])

    const loadData = useCallback((id) => {
        setState({
            loading: true
        })
        DanhGiaAPI.getCBLDanhGiaSv(id)
            .then(res => {
                setState({
                    tree: res?.data?.tieuChi || [],
                    dotDanhGia: res?.data?.dotDanhGia,
                    sinhVien: res?.data?.sinhVien
                })
                if (!res?.data?.danhGia?.SinhVienDanhGia) {
                    // notification.warn({
                    //     message: 'Sinh viên chưa đánh giá'
                    // })
                    message.warning('Sinh viên chưa đánh giá');
                }
            })
            .catch(err => {
                // notification.warning({
                //     message: err?.response?.data?.message || 'Lỗi khi tải dữ liệu'
                // })
                message.warning(err?.response?.data?.message || 'Lỗi khi tải dữ liệu');
            })
            .finally(() => setState({
                loading: false
            }))
    }, [])

    const onSubmit = useCallback(() => {
        refTableDanhGia?.current?.submit()
    }, [refTableDanhGia])

    const onSuccess = useCallback((values) => {
        const payload = {}
        Object.keys(values).forEach((key) => {
            if (key.includes('SoDiemCBL')) {
                const id = key.split('-')[1];
                payload[id] = values[key];
            }
        })
        setState({
            loading: true
        })
        DanhGiaAPI.postCBLDanhGiaSV(idSV, payload)
            .then(response => {
                // notification.success({
                //     message: 'Cập nhật thành công'
                // })
                 message.success('Cập nhật thành công');
            })
            .catch(err => {
                console.log(err?.response)
                if (err?.response?.status == 422) {
                    const data = err?.response?.data || []
                    const errors = data.map((d) => ({
                        name: `SoDiemCBL-${d}`,
                        errors: ['Lỗi']
                    }))
                    refTableDanhGia?.current?.setFieldsValue(errors)
                }
                // else notification.error({
                //     message: 'Lỗi'
                // })
                else message.error(err?.response?.data?.message || 'Lỗi');

            })
            .finally(() => setState({
                loading: false
            }))
    }, [refTableDanhGia, idSV])

    const onNext = useCallback(() => {
        if (!next) return
        history.push(`/sv/canbolop-danh-gia/${next?.id}?masv=${next?.MaSV}`)
    }, [next])

    const onPrev = useCallback(() => {
        if (!prev) return
        history.push(`/sv/canbolop-danh-gia/${prev?.id}?masv=${next?.MaSV}`)
    }, [prev])

    const gotoSVChange = useCallback((id) => {
        if (!id) return
        history.push(`/sv/canbolop-danh-gia/${id}`)
    }, [])

    const onOpenGhiChu = useCallback(() => {
        refModalGhiChu.current?.showModal()
        console.log(refModalGhiChu.current)
    }, [])

    const trangThai = current?.TrangThai ? current?.TrangThai == '0' ? '' : `(${current?.TrangThai})` : state?.sinhVien?.TrangThai ? state?.sinhVien?.TrangThai == '0' ? '' : `(${state?.sinhVien?.TrangThai})` : ''

    return (
        <LayoutWrapper className='danh-gia-page'>
            <Row className='bg-white p-3 content'>
                <Col span={24}>
                    <Row>
                        <Col span={12}>
                            <Row>
                                <Col>
                                    <a href={`/chunhiem/chitiet/${current?.masv || state?.sinhVien?.masv}`} target='_blank'>
                                        {`${current?.hodem || state?.sinhVien?.hodem || ''} ${current?.ten || state?.sinhVien?.ten || ''} - ${current?.masv || state?.sinhVien?.masv || ''} 
                                        ${trangThai}`}
                                    </a>
                                </Col>
                            </Row>
                        </Col>
                        <Col span={12}>
                            <Row justify='end' gutter={[5, 5]}>
                                {
                                    dsSinhViens && dsSinhViens.length > 0 &&
                                    <Col span={10}>
                                        <Select
                                            showSearch
                                            placeholder='Chọn sinh viên'
                                            notFoundContent='Không có sinh viên'
                                            value={Number(idSV)}
                                            filterOption={(input, option) =>
                                                toUnsigned(option.children.toLowerCase()).indexOf(toUnsigned(input.toLowerCase())) >= 0
                                            }
                                            style={{
                                                width: '100%',
                                            }}
                                            onChange={gotoSVChange}
                                        >
                                            {
                                                dsSinhViens?.map(d => (
                                                    <Option value={d?.id} key={d?.id}>
                                                        {`${d?.masv || ''} - ${d?.hodem || ''} ${d?.ten || ''}`}
                                                    </Option>
                                                ))
                                            }
                                        </Select>
                                    </Col>
                                }
                                <Col>
                                    <Button
                                        type='primary'
                                        disabled={state.loading || !prev}
                                        icon={<LeftCircleOutlined />}
                                        onClick={onPrev}
                                    />
                                </Col>
                                <Col>
                                    <Button
                                        type='primary'
                                        disabled={state.loading || !next}
                                        icon={<RightCircleOutlined />}
                                        onClick={onNext}
                                    />
                                </Col>
                                <Col>
                                    <Button type='primary' disabled={state.loading} onClick={onSubmit} >Cập nhật</Button>
                                </Col>
                            </Row>
                        </Col>
                    </Row>
                </Col>
                <Col span={24} className='mt-3'>
                    <TableDanhGia
                        tree={state.tree}
                        loading={state.loading}
                        type='CBL'
                        ref={refTableDanhGia}
                        onSuccess={onSuccess}
                    />
                </Col>
            </Row>
            <ModalGhiChu
                ref={refModalGhiChu}
            />
        </LayoutWrapper>
    )
};

export default SVDanhGia
