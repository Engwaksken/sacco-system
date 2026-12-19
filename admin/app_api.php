<script src='https://js.paystack.co/v1/inline.js'></script>
<!--- paystack js --->
	<script>
  function payWithPaystack(){
    var handler = PaystackPop.setup({
      key: '<?php echo $swiftbank_gateskey; ?>',
      email: '<?php echo $swiftbank_gatesemail; ?>',
      amount: <?php echo $depositeAmounts*100; ?>,
      currency: "UGX",
      ref: ''+Math.floor((Math.random() * 1000000000) + 1), // generates a pseudo-unique reference. Please replace with a reference you generated. Or remove the line entirely so our API will generate one for you
      firstname: '',
      lastname: '',
      // label: "Optional string that replaces customer email"
      metadata: {
         custom_fields: [
            {
                display_name: "Mobile Number",
                variable_name: "mobile_number",
                value: "+2568012345678"
            }
         ]
      },
      callback: function(response){
  window.location = "sah?reference=<?php echo $swiftbank_transcode; ?>";
},
      onClose: function(){
          alert('window closed');
      }
    });
    handler.openIframe();
  }
</script>
<!---- end paystadck js ---->