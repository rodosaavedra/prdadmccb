<div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
        <form action="{{ action('ProductController@saveQuickProduct') }}" method="post" id="quick_add_product_form">
            @csrf

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="modalTitle">@lang('product.add_new_product')</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="name">{{ __('product.product_name') }}:* </label>
                            <input type="text" name="name" value="{{ $product_name }}" class="form-control" required placeholder="{{ __('product.product_name') }}">
                            <select name="type" class="hide" id="type">
                                <option value="single">Single</option>
                                <option value="variable">Variable</option>
                            </select>
                        </div>
                    </div>
                    <!-- Resto del contenido del formulario... -->
                </div>
                <div class="row">
                    <div class="form-group col-sm-11 col-sm-offset-1">
                        @include('mdmie.partials.single_product_form_part', ['profit_percent' => $default_profit_percent])
                    </div>
                </div>
                @if(!empty($product_for) && $product_for == 'pos')
                    @include('mdmie.partials.quick_product_opening_stock', ['locations' => $locations])
                @endif
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary" id="submit_quick_product">@lang('messages.save')</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">@lang('messages.close')</button>
            </div>
        </form>
    </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->


  <script type="text/javascript">
    $(document).ready(function(){

      CKEDITOR.config.height = 60;
      CKEDITOR.replace('product_description');

      $("form#quick_add_product_form").validate({
        rules: {
            sku: {
                remote: {
                    url: "/products/check_product_sku",
                    type: "post",
                    data: {
                        sku: function() {
                            return $( "#sku" ).val();
                        },
                        product_id: function() {
                            if($('#product_id').length > 0 ){
                                return $('#product_id').val();
                            } else {
                                return '';
                            }
                        },
                    }
                }
            },
            expiry_period:{
                required: {
                    depends: function(element) {
                        return ($('#expiry_period_type').val().trim() != '');
                    }
                }
            }
        },
        messages: {
            sku: {
                remote: LANG.sku_already_exists
            }
        },
        submitHandler: function (form) {

          var form = $("form#quick_add_product_form");
          var url = form.attr('action');
          form.find('button[type="submit"]').attr('disabled', true);
          $.ajax({
              method: "POST",
              url: url,
              dataType: 'json',
              data: $(form).serialize(),
              success: function(data){
                  $('.quick_add_product_modal').modal('hide');
                  if( data.success){
                      toastr.success(data.msg);
                      if (typeof get_purchase_entry_row !== 'undefined') {
                        get_purchase_entry_row( data.product.id, 0 );
                      }
                      $(document).trigger({type: "quickProductAdded", 'product': data.product, 'variation': data.variation });
                  } else {
                      toastr.error(data.msg);
                  }
              }
          });
          return false;
        }
      });
    });
  </script>
