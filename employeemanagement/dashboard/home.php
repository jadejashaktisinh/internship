
  <div class="container py-5">
    <h2 class="mb-4 text-center">Employee Analytics Dashboard</h2>

    <div class="row g-4">

      <div class="col-md-6">
        <div class="chart-card">
          <h5 class="text-center">Gender Distribution</h5>
          <canvas id="genderChart" height="300"></canvas>
        </div>
      </div>

      <div class="col-md-6">
        <div class="chart-card">
          <h5 class="text-center">Employees by Department</h5>
          <canvas id="departmentChart" height="300"></canvas>
        </div>
      </div>

      <div class="col-12">
        <div class="chart-card">
          <h5 class="text-center">Employees by Designation</h5>
          <canvas id="designationChart" height="100"></canvas>
        </div>
      </div>

    </div>
  </div>

  <script type="module" src="../assets/js/employeAnalytics.js"></script>
 </body>
</html>
