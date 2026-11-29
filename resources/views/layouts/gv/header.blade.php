<div>
    <nav class="navbar navbar-light bg-white" id='nav'>
        <div class="container-fluid d-flex align-items-center justify-content-between">
            <div>
                <i class='fa fa-bars' style='font-size: 26px; cursor: pointer' onClick='openSider()'> </i>
            </div>
            @php
                use App\Entity\DM_DotDanhGia; 
                $hienHanh = DM_DotDanhGia::where('HienHanh', 1)->with('hocKy')->first();
                if (!empty($hienHanh)) echo("<div><span>Học kỳ {$hienHanh->hocKy->hocky} năm học {$hienHanh->hocKy->nambatdau} - {$hienHanh->hocKy->namketthuc}</span></div>")
            @endphp
            <div class='nav-right position-relative'>
                <div onClick='openDropdown()'>
                    <img class='rounded-circle' src='/images/logo.png' />
                    
                </div>
                <div id="drop-down" class='position-absolute user-dropdown d-none'>
                    <div>
                        <div class='dropdown-arrow' style="
                        position: absolute;
                        display: block;
                        width: 8.5px;
                        background: transparent;
                        height: 8.5px;
                        border: 4.25px solid white;
                        transform: rotate(45deg);
                        /* z-index: -1; */
                        top: -5px;
                        left: 71px;
                    "></div>
                        <div class='user-dropdown-content bg-white '
                        style='box-shadow: rgb(0 0 0 / 20%) 0px 2px 10px; border-radius: 4px; '>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</div>
