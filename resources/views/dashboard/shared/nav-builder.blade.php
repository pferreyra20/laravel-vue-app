

    <div class="c-sidebar-brand">
        <img class="c-sidebar-brand-full" src="{{ url('/assets/brand/coreui-base-white.svg') }}" width="118" height="46" alt="SGT Logo">
        <img class="c-sidebar-brand-minimized" src="{{ url('assets/brand/coreui-signet-white.svg') }}" width="118" height="46" alt="SGT Logo">
    </div>
    @if(Auth::check()) 
        <ul class="c-sidebar-nav">
            <li @click="menu=0" class="c-sidebar-nav-item">
                <a class="c-sidebar-nav-link">
                    <i class="cil-laptop c-sidebar-nav-icon"></i>Escritorio
                </a>
            </li>
            <template v-if="general_licencia == 1">
                <li class="c-sidebar-nav-dropdown">
                    <a class="c-sidebar-nav-dropdown-toggle">
                        <span class="cil-contact c-sidebar-nav-icon"></span>Pacientes
                    </a>
                    <ul class="c-sidebar-nav-dropdown-items">
                        <li @click="menu=1" class="c-sidebar-nav-item">
                            <a class="c-sidebar-nav-link">
                                <span class=" c-sidebar-nav-icon"></span>Pacientes
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="c-sidebar-nav-dropdown">
                    <a class="c-sidebar-nav-dropdown-toggle">
                        <span class="cil-line-weight c-sidebar-nav-icon"></span>Abonos
                    </a>
                    <ul class="c-sidebar-nav-dropdown-items">
                        <li @click="menu=2" class="c-sidebar-nav-item">
                            <a class="c-sidebar-nav-link">
                                <span class=" c-sidebar-nav-icon"></span>Abonos
                            </a>
                        </li>

                        <li @click="menu=3" class="c-sidebar-nav-item">
                            <a class="c-sidebar-nav-link">
                                <span class=" c-sidebar-nav-icon"></span>Listado general
                            </a>
                        </li>
                    </ul>
                </li>
            </template>
        </ul>
    @endif 
    <button class="c-sidebar-minimizer c-class-toggler" type="button" data-target="_parent" data-class="c-sidebar-minimized"></button>
</div>