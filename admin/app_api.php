<script src='https://js.paystack.co/v1/inline.js'></script>
<!--- paystack js --->
	<script>
  function payWithPaystack(){
    var handler = PaystackPop.setup({
      key: '<?php echo $swiftbank_gateskey; ?>',
      email: '<?php echo $swiftbank_gatesemail; ?>',
      amount: <?php echo $depositeAmounts*100; ?>,
      currency: "<?php echo SWIFT_PAYSTACK_CURRENCY; ?>",
      ref: '<?php echo swift_paystack_ref('CDP'.$swiftbank_transcode); ?>', // our record code + random part; the server checks it with Paystack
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
  window.location = "sah?sah=<?php echo (int)$swiftbank_bioid; ?>&reference=" + encodeURIComponent(response.reference);
},
      onClose: function(){
          alert('window closed');
      }
    });
    handler.openIframe();
  }
</script>
<!---- end paystadck js ---->