<form method="get" class = "srch-frm brd-rd5" action="<?php  echo esc_url(home_url('/')); ?>">
	<input name="s" type="text" required="" placeholder="<?php esc_attr_e('Enter Your Keywords...','kriate'); ?>" value="" onfocus="if (this.value = '') {this.value = '';}" onblur="if (this.value == '') {this.value = '<?php esc_attr_e('Enter Your Keywords...','kriate'); ?>';}" >
	<button type="submit"><i class="fas fa-search"></i></button>
</form>