@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Dashboard</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">Dashboard</li>
        </ol>
      </div><!-- /.col -->
    </div><!-- /.row -->
  </div><!-- /.container-fluid -->
</div>
<!-- /.content-header -->

<!-- Main content -->
<section class="content">
  <div class="container-fluid">
    <!-- Small boxes (Stat box) -->
    <div class="row">
      <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-info">
          <div class="inner">
            <h3>25</h3>
            <p>New Orders</p>
          </div>
          <div class="icon">
            <i class="ion ion-bag"></i>
          </div>
          <a href="{{ route('admin.services.index') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>
      <!-- ./col -->
      <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-success">
          <div class="inner">
            <h3>53<sup style="font-size: 20px">%</sup></h3>
            <p>Bounce Rate</p>
          </div>
          <div class="icon">
            <i class="ion ion-stats-bars"></i>
          </div>
          <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>
      <!-- ./col -->
      <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-warning">
          <div class="inner">
            <h3>150</h3>
            <p>User Registrations</p>
          </div>
          <div class="icon">
            <i class="ion ion-person-add"></i>
          </div>
          <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>
      <!-- ./col -->
      <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-danger">
          <div class="inner">
            <h3>65</h3>
            <p>Unique Visitors</p>
          </div>
          <div class="icon">
            <i class="ion ion-pie-graph"></i>
          </div>
          <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>
      <!-- ./col -->
    </div>
    <!-- /.row -->
    
    <!-- Quick Actions -->
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-cogs mr-1"></i>
              Quick Actions
            </h3>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-3">
                <a href="{{ route('admin.profile.index') }}" class="btn btn-primary btn-block">
                  <i class="fas fa-building mr-2"></i>
                  Profile Management
                </a>
              </div>
              <div class="col-md-3">
                <a href="{{ route('admin.services.index') }}" class="btn btn-success btn-block">
                  <i class="fas fa-concierge-bell mr-2"></i>
                  Services
                </a>
              </div>
              <div class="col-md-3">
                <a href="{{ route('admin.faq.index') }}" class="btn btn-warning btn-block">
                  <i class="fas fa-question-circle mr-2"></i>
                  FAQ Management
                </a>
              </div>
              <div class="col-md-3">
                <a href="{{ route('admin.services.index') }}" class="btn btn-info btn-block">
                  <i class="fas fa-coffee mr-2"></i>
                  Coffee Menu
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Export Data Section -->
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-download mr-1"></i>
              Data Export
            </h3>
          </div>
          <div class="card-body">
            <div class="row">
              <!-- Services Export -->
              <div class="col-md-3">
                <div class="card card-outline card-success">
                  <div class="card-header">
                    <h3 class="card-title">Services Data</h3>
                  </div>
                  <div class="card-body">
                    <p class="text-muted">Export all services data</p>
                    <div class="btn-group-vertical w-100">
                      <a href="{{ route('admin.export.services.excel') }}" class="btn btn-success btn-sm">
                        <i class="fas fa-file-excel"></i> Excel Format
                      </a>
                      <a href="{{ route('admin.export.services.pdf') }}" class="btn btn-danger btn-sm">
                        <i class="fas fa-file-pdf"></i> PDF Format
                      </a>
                    </div>
                  </div>
                </div>
              </div>
              
              <!-- FAQ Export -->
              <div class="col-md-3">
                <div class="card card-outline card-warning">
                  <div class="card-header">
                    <h3 class="card-title">FAQ Data</h3>
                  </div>
                  <div class="card-body">
                    <p class="text-muted">Export all FAQ data</p>
                    <div class="btn-group-vertical w-100">
                      <a href="{{ route('admin.export.faq.excel') }}" class="btn btn-success btn-sm">
                        <i class="fas fa-file-excel"></i> Excel Format
                      </a>
                      <a href="{{ route('admin.export.faq.pdf') }}" class="btn btn-danger btn-sm">
                        <i class="fas fa-file-pdf"></i> PDF Format
                      </a>
                    </div>
                  </div>
                </div>
              </div>
              
              <!-- Coffee Menu Export -->
              <div class="col-md-3">
                <div class="card card-outline card-info">
                  <div class="card-header">
                    <h3 class="card-title">Coffee Menu</h3>
                  </div>
                  <div class="card-body">
                    <p class="text-muted">Export coffee menu data</p>
                    <div class="btn-group-vertical w-100">
                      <a href="{{ route('admin.export.coffee.excel') }}" class="btn btn-success btn-sm">
                        <i class="fas fa-file-excel"></i> Excel Format
                      </a>
                      <a href="{{ route('admin.export.coffee.pdf') }}" class="btn btn-danger btn-sm">
                        <i class="fas fa-file-pdf"></i> PDF Format
                      </a>
                    </div>
                  </div>
                </div>
              </div>
              
              <!-- All Data Export -->
              <div class="col-md-3">
                <div class="card card-outline card-primary">
                  <div class="card-header">
                    <h3 class="card-title">Complete Data</h3>
                  </div>
                  <div class="card-body">
                    <p class="text-muted">Export all data combined</p>
                    <div class="btn-group-vertical w-100">
                      <a href="{{ route('admin.export.all.excel') }}" class="btn btn-success btn-sm">
                        <i class="fas fa-file-excel"></i> Excel Format
                      </a>
                      <a href="{{ route('admin.export.all.pdf') }}" class="btn btn-danger btn-sm">
                        <i class="fas fa-file-pdf"></i> PDF Format
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Recent Activity -->
    <div class="row">
      <div class="col-md-8">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-chart-pie mr-1"></i>
              Website Statistics
            </h3>
          </div>
          <div class="card-body">
            <canvas id="salesChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
          </div>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Recent Activity</h3>
          </div>
          <div class="card-body">
            <div class="timeline">
              <div class="time-label">
                <span class="bg-red">Today</span>
              </div>
              <div>
                <i class="fas fa-user bg-blue"></i>
                <div class="timeline-item">
                  <span class="time"><i class="fas fa-clock"></i> 2 hours ago</span>
                  <h3 class="timeline-header">New customer registration</h3>
                  <div class="timeline-body">
                    Ahmad Sahroni registered as a new customer
                  </div>
                </div>
              </div>
              <div>
                <i class="fas fa-shopping-cart bg-green"></i>
                <div class="timeline-item">
                  <span class="time"><i class="fas fa-clock"></i> 5 hours ago</span>
                  <h3 class="timeline-header">New order received</h3>
                  <div class="timeline-body">
                    Order 2521 - Korean Iced Americano x2, CreamyLatte x1
                  </div>
                </div>
              </div>
              <div>
                <i class="fas fa-edit bg-yellow"></i>
                <div class="timeline-item">
                  <span class="time"><i class="fas fa-clock"></i> 1 day ago</span>
                  <h3 class="timeline-header">Page updated</h3>
                  <div class="timeline-body">
                    Coffee Menu page content was updated
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div><!-- /.container-fluid -->
</section>
<!-- /.content -->
@endsection

@section('scripts')
<script>
$(function () {
  // Sales Chart
  var salesChartCanvas = $('#salesChart').get(0).getContext('2d')
  var salesChartData = {
    labels  : ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
    datasets: [
      {
        label               : 'Coffee Sales',
        backgroundColor     : 'rgba(60,141,188,0.9)',
        borderColor         : 'rgba(60,141,188,0.8)',
        pointRadius          : false,
        pointColor          : '#3b8bba',
        pointStrokeColor    : 'rgba(60,141,188,1)',
        pointHighlightFill  : '#fff',
        pointHighlightStroke: 'rgba(60,141,188,1)',
        data                : [28, 48, 40, 19, 86, 27, 90]
      }
    ]
  }

  var salesChartOptions = {
    maintainAspectRatio : false,
    responsive : true,
    legend: {
      display: false
    },
    scales: {
      xAxes: [{
        gridLines : {
          display : false,
        }
      }],
      yAxes: [{
        gridLines : {
          display : false,
        }
      }]
    }
  }

  new Chart(salesChartCanvas, {
    type: 'line',
    data: salesChartData,
    options: salesChartOptions
  })
})
</script>
@endsection