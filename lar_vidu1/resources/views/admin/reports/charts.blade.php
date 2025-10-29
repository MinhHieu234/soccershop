@extends('layouts.admin')

@section('title','Biểu đồ báo cáo')

@section('content')
<div class="container mt-4">
  <h2 class="mb-4">📊 Report Charts</h2>
  <div class="row">
    <div class="col-lg-6 mb-4">
      <div class="card shadow-sm h-100">
        <div class="card-header">Doanh thu theo danh mục</div>
        <div class="card-body"><canvas id="categoryRevenueChart"></canvas></div>
      </div>
    </div>
    <div class="col-lg-6 mb-4">
      <div class="card shadow-sm h-100">
        <div class="card-header">Doanh thu theo ngày (30 ngày)</div>
        <div class="card-body"><canvas id="revenueByDateChart"></canvas></div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function(){
  const mk = (el,type,labels,data,label)=> new Chart(el,{
    type:type,
    data:{labels:labels,datasets:[{label:label,data:data,backgroundColor:['#36A2EB','#FF6384','#FFCE56','#4BC0C0','#9966FF']}]},
    options:{responsive:true,maintainAspectRatio:false}
  });

  // Chỉ giữ lại 2 biểu đồ
  mk(document.getElementById('categoryRevenueChart'),'bar',@json($catLabels),@json($catRevenue),'Doanh thu (VND)');
  mk(document.getElementById('revenueByDateChart'),'line',@json($revDateLabels),@json($revDateData),'Doanh thu (VND)');
});
</script>
@endsection
