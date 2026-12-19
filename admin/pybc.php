<script>
// Set new default font family and font color to mimic Bootstrap's default styling
Chart.defaults.global.defaultFontFamily = 'Nunito', '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
Chart.defaults.global.defaultFontColor = '#858796';

// Pie Chart Example
var ctx = document.getElementById("myPieChart");
var myPieChart = new Chart(ctx, {
  type: 'doughnut',
  data: {
    labels: ["<?php echo $swiftbank_currMonth; ?>", "<?php echo $swiftbank_coreMonth1; ?>", "<?php echo $swiftbank_coreMonth2; ?>", "<?php echo $swiftbank_coreMonth3; ?>", "<?php echo $swiftbank_coreMonth4; ?>", "<?php echo $swiftbank_coreMonth5; ?>", "<?php echo $swiftbank_coreMonth6; ?>"],
    datasets: [{
      data: ["<?php echo $swiftbank_principalloan; ?>", "<?php echo $swiftbank_grandloan1; ?>", "<?php echo $swiftbank_grandloan2; ?>", "<?php echo $swiftbank_grandloan3; ?>", "<?php echo $swiftbank_grandloan4; ?>", "<?php echo $swiftbank_grandloan5; ?>", "<?php echo $swiftbank_grandloan6; ?>"],
      backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#36e9cc', '#16b9ce', '#36b9bb'],
      hoverBackgroundColor: ['#2e59d9', '#17a673', '#2c9faf'],
      hoverBorderColor: "rgba(234, 236, 244, 1)",
    }],
  },
  options: {
    maintainAspectRatio: false,
    tooltips: {
      backgroundColor: "rgb(255,255,255)",
      bodyFontColor: "#858796",
      borderColor: '#dddfeb',
      borderWidth: 1,
      xPadding: 15,
      yPadding: 15,
      displayColors: false,
      caretPadding: 10,
    },
    legend: {
      display: false
    },
    cutoutPercentage: 80,
  },
});
</script>