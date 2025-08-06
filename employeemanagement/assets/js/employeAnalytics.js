import { Admin } from "./classes/Admin.mjs";

async function Analytoics() {
    let admin = new Admin;

    let designation = await admin.getDesignationEmploye();
    let department = await admin.getDepartmentEmploye();
    let gender = await admin.getGenderData();
    console.log(department);

    const desigCtx = document.getElementById('designationChart').getContext('2d');
    new Chart(desigCtx, {
        type: 'bar',
        data: {
            labels: designation.label,
            datasets: [{
                label: 'Number of Employees',
                data: designation.data,
                backgroundColor: '#6610f2'
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    stepSize: 5
                }
            }
        }
    });
    const deptCtx = document.getElementById('departmentChart').getContext('2d');
    new Chart(deptCtx, {
      type: 'bar',
      data: {
        labels: department.label,
        datasets: [{
          label: 'Number of Employees',
          data: department.data,
          backgroundColor: '#198754'
        }]
      },
      options: {
        scales: {
          y: {
            beginAtZero: true,
            stepSize: 5
          }
        }
      }
    });

     const genderCtx = document.getElementById('genderChart').getContext('2d');
    new Chart(genderCtx, {
      type: 'pie',
      data: {
        labels: gender.label,
        datasets: [{
          data: gender.data,
          backgroundColor: ['#0d6efd', '#dc3545', '#ffc107'],
        }]
      }
    });
}
Analytoics();


export default Analytoics;