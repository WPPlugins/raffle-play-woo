<div class="woocommerce_rpwoo_answer_box wc-metabox closed form-field" rel="<?php echo esc_attr( $answer_key ); ?>">
	<div class="woocommerce_answer_data" style='padding:10px;'>
		<table cellpadding="0" cellspacing="0" width="100%">
			<tbody>
				<tr >
					<td colspan='3'>
						<input type="text" class="rpwoo_answer  input_text" name="rpwoo_answer[<?php echo esc_attr( $answer_key ); ?>]" size="20" value="<?php echo esc_attr( $answer['text'] ); ?>" data-answer-id="<?php echo esc_attr( $answer_key ) ?>" />
					</td>
					<td class="remove-answer"><a href="#" class="remove_row delete"><?php esc_html_e( 'Remove', 'raffle-play-woo' ); ?></a></td>
				</tr>
			</tbody>
		</table>
	</div>
</div>

<style>
	td.remove-answer a{
		padding: 5px;
		text-decoration: none;
		border: 1px solid black;
		background: lightblue;
		border-radius: 5px;
	}

	button.add_rpwoo_answer{
		margin-bottom: 15px !important;
	}
</style>