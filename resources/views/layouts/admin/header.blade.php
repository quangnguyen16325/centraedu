<div>
    <nav class="navbar navbar-light bg-white" id='nav'>
        <div class="container-fluid d-flex align-items-center justify-content-between">
            <div>
                <i class='fa fa-bars' style='font-size: 26px; cursor: pointer' onClick='openSider()'> </i>
            </div>
            @php
                use App\Entity\DM_DotDanhGia; 
                use App\Entity\Namhoc;
                
                $hienHanh = DM_DotDanhGia::where('HienHanh', 1)->with('hocKy')->first();
                $namhoc = Namhoc::select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->get()->toArray();
                
                // Check if we have data in the view scope
                $nh_hienhanh_local = isset($nhHienhanh) ? $nhHienhanh : ($hienHanh->hocKy ?? null);
                
                // Get from session or URL params or default
                $selected_namhoc_id = request('namhoc') 
                    ?? session('admin_namhoc_id') 
                    ?? ($nh_hienhanh_local['id'] ?? null);
                
                $selected_hocky = request('hocky') 
                    ?? session('admin_hocky') 
                    ?? ($nh_hienhanh_local['hocky'] ?? null);
            @endphp
            
            @if(!empty($nh_hienhanh_local) && !empty($namhoc))
            <div class="d-flex align-items-center gap-2" id="global-namhoc-selector">
                <select class="form-select form-select-sm hocky-selector" style="width: auto; min-width: 120px;">
                    @php
                        $hk1 = $selected_hocky == 1 ? 'selected' : '';
                        $hk2 = $selected_hocky == 2 ? 'selected' : '';
                        $hk3 = $selected_hocky == 3 ? 'selected' : '';
                    @endphp
                    <option {{ $hk1 }} value="1">Học kỳ 1</option>
                    <option {{ $hk2 }} value="2">Học kỳ 2</option>
                    <option {{ $hk3 }} value="3">Học kỳ hè</option>
                </select>
                
                <select class="form-select form-select-sm namhoc-selector" style="width: auto; min-width: 180px;">
                    @php
                        $array = array();
                    @endphp
                    @foreach ($namhoc as $item)
                        @php
                            if (!in_array($item['id'], $array)) $array[] = $item['id'];
                            else continue;
                            $namhientai = ($selected_namhoc_id == $item['id']) ? 'selected' : '';
                        @endphp
                        <option {{ $namhientai }} value="{{ $item['id'] }}">
                            Năm học {{ $item['nambatdau'] }} - {{ $item['namketthuc'] }}
                        </option>
                    @endforeach
                </select>
            </div>
            @elseif (!empty($hienHanh->hocKy))
                <div><span>Học kỳ {{ $hienHanh->hocKy->hocky }} năm học {{ $hienHanh->hocKy->nambatdau }} - {{ $hienHanh->hocKy->namketthuc }}</span></div>
            @endif
            <div class='nav-right position-relative'>
                <div onClick='openDropdown()'>
                    <img class='rounded-circle' src='/images/logo.png' />
                    <span>
                        @if (!empty(Session::get('gv')))
                        {{ Session::get('gv')->chucdanh }}.{{ Session::get('gv')->hodem }} {{ Session::get('gv')->ten }} 
                        @endif
                    </span>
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
                            <a  href="{{ route('logout') }}"
                                onclick="event.preventDefault();
                                document.getElementById('logout-form').submit();"
                                class='dropdown-tag w-100 d-flex' style="padding: 7px 15px">
                                <span><i class='fa fa-sign-out'></i></span>
                                <span class="ps-2">Logout</span>
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</div>
<script>
    function openMenu() {
        console.log('sss')
    }
    
    // Reload page with năm học/học kỳ parameters when selector changes
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Header script loaded');
        const headerSelectors = document.querySelector('#global-namhoc-selector');
        console.log('Header selectors found:', headerSelectors);
        
        if (headerSelectors) {
            const namhocSelector = headerSelectors.querySelector('.namhoc-selector');
            const hockySelector = headerSelectors.querySelector('.hocky-selector');
            
            console.log('Selectors:', namhocSelector, hockySelector);
            
            function reloadWithParams() {
                const namhoc_id = namhocSelector ? namhocSelector.value : '';
                const hocky = hockySelector ? hockySelector.value : '';
                
                console.log('Reloading with:', namhoc_id, hocky);
                
                // Build URL with parameters and reload
                const url = new URL(window.location.href);
                url.searchParams.set('namhoc', namhoc_id);
                url.searchParams.set('hocky', hocky);
                
                window.location.href = url.toString();
            }
            
            if (namhocSelector) {
                namhocSelector.addEventListener('change', reloadWithParams);
                console.log('Added listener to namhoc selector');
            }
            
            if (hockySelector) {
                hockySelector.addEventListener('change', reloadWithParams);
                console.log('Added listener to hocky selector');
            }
        } else {
            console.log('No global-namhoc-selector found');
        }
    });
</script>
