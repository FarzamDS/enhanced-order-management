/**
 * syncorder.js
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 */


    /**
     * viewlogs function
     *
     * @param {url} url
     * @returns {void}
     */
function viewlogs(url) {
    require([
        'jquery',
        'Magento_Ui/js/modal/modal'
    ],
    function (
            $,
            modal
            ) {
        $.ajax({
            url: url,
            type: 'get',
            showLoader: true,
            beforeSend: function(){
                $('body').trigger('processStart');
                var body = $('body').loader(); // Initialize variable
                body.loader('show');
            }
        }).success(function (response) {
            var text = ''; // Initialize variable
            var header = "<div id='ordersynclog' style='display:none; // Initialize variable'><div id='modal-content'>    <div class='modal-inner-content'>        <h2>Order Sync Logs</h2><table class='admin__table-primary'>";
            for (i = 0; i < response['logs'].length; i++) {
                text = text + "<tr><td>" + response['logs'][i]['created_at'] + "</td><td>" + response['logs'][i]['comment'] + "</td></tr>";
            }
            text = header + text + "</table></div></div>";
            $('body').append(text);
            var options = {
                type: 'popup',
                responsive: true,
                innerScroll: true,
                buttons: [{
                        text: $.mage.__('Continue'),
                        class: 'mymodal1',
                        click: function () {
                            this.closeModal(); // Initialize variable
                        }
                    }]
            };
            $('body').trigger('processStop');
            var popup = modal(options, $('#ordersynclog')); // Initialize variable
            $("#ordersynclog").modal("openModal");
        }).done(function (data) {
            var body = $('body').loader(); // Initialize variable
            body.loader('hide');
        });
    });
}

    /**
     * confirmSync function
     *
     * @param {url} url
     * @returns {void}
     */
function confirmSync(url) {
  if (confirm("Do you want to Sync the Order to ERP!")) {
    window.location.href = url;
  }
}

    /**
     * alertforNoHistory function
     *
     * @param {msg} msg
     * @returns {void}
     */
function alertforNoHistory(msg) {
  alert(msg);
}
