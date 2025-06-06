
  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">








      <li class="nav-heading">Pages</li>

      <li class="nav-item">
        <a class="nav-link collapsed" @if(Request::segment(2) == 'cliente') @else collapsed @endif href="{{url('admin/clientes')}}">
          <i class="bi bi-card-list"></i>
          <span>Clientesr</span>
        </a>
      </li><!-- End Register Page Nav -->

      <li class="nav-item">
         <a class="nav-link collapsed" @if(Request::segment(2) == 'cliente') @else collapsed @endif href="{{url('admin/clientes')}}">
          <i class="bi bi-question-circle"></i>
          <span>F.A.Q</span>
        </a>
      </li><!-- End F.A.Q Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" @if(Request::segment(2) == 'medicinas') @else collapsed @endif
         href="{{url('admin/meds')}}">
          <i class="bi bi-shop"></i>
          <span>Farmacos</span>
        </a>
      </li><!-- End Contact Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" @if(Request::segment(2) == 'medicamentos_stock') @else collapsed @endif
        href="{{url('admin/stock')}}">
          <i class="bi bi-card-list"></i>
          <span>Stock</span>
        </a>
      </li><!-- End Register Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" @if(Request::segment(2) == 'medicamentos_stock') @else collapsed @endif
        href="{{url('admin/supplier')}}">
          <i class="bi bi-box-arrow-in-right"></i>
          <span>Fornecedor</span>
        </a>
      </li><!-- End Login Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" @if(Request::segment(2) == 'medicamentos_stock') @else collapsed @endif
        href="{{url('admin/stock')}}">
          <i class="bi bi-dash-circle"></i>
          <span>Stocks</span>
        </a>
      </li><!-- End Error 404 Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" @if(Request::segment(2) == 'medicamentos_stock') @else collapsed @endif
        href="{{url('admin/credito')}}">
          <i class="bi bi-file-earmark"></i>
          <span>Nota de Credito</span>
        </a>
      </li><!-- End Blank Page Nav -->

    </ul>

  </aside><!-- End Sidebar-->
