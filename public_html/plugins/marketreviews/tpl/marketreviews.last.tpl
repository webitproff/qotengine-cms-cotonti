<!-- BEGIN: MAIN -->
<!-- IF {REVIEWS_ROW_TRUE} -->
<div class="px-0 px-md-3 py-2">
	<div class="latest-reviews">
		<h2 class="h5 mb-3">{PHP.L.marketreviews_last_index}</h2>
		<div id="reviewsCarousel" class="carousel slide">
			<div class="carousel-inner d-flex flex-nowrap overflow-hidden">
				<!-- BEGIN: REVIEW_ROW -->
				<div class="carousel-item <!-- IF {REVIEW_ROW_NUM} == 1 -->active<!-- ENDIF -->">
					<div class="card h-100 text-center" style="background-color: var(--bs-sidebar-bg);">
						<div class="card-body d-flex flex-column">
							<h5 class="card-title mb-2"><a href="{REVIEW_ROW_MARKETURL}#{REVIEW_ROW_ID}">{REVIEW_ROW_TITLE}</a></h5>
							<div class="mb-2"><span class="review-stars">{REVIEW_ROW_STARS}</span></div>
							<p class="card-text flex-grow-1">{REVIEW_ROW_TEXT|cot_string_truncate($this, 150)}</p>
							<div class="d-flex align-items-center justify-content-center mb-2 text-center">
								<!-- IF {PHP|cot_plugin_active('userimages')} -->
								<!-- IF {REVIEW_ROW_OWNER_AVATAR_SRC} -->
								<img src="{REVIEW_ROW_OWNER_AVATAR_SRC}"
								alt="{REVIEW_ROW_OWNER_NICKNAME}"
								class="rounded-circle me-2 flex-shrink-0"
								width="40" height="40" />
								<!-- ELSE -->
								<img src="{PHP.R.userimg_default_avatar}"
								alt="{REVIEW_ROW_OWNER_NICKNAME}"
								class="rounded-circle me-2 flex-shrink-0"
								width="40" height="40" />
								<!-- ENDIF -->
								<!-- ENDIF -->
								<div class="min-w-0">
									<small class="text-muted">{PHP.L.marketreviews_author}:</small>
									<div class="fw-semibold text-truncate">
										<a href="{REVIEW_ROW_OWNER_DETAILS_URL}" class="link-success text-decoration-none">
											{REVIEW_ROW_OWNER_NAME}
										</a>
									</div>
								</div>
							</div>
							<small class="text-muted mt-auto">
								{PHP.L.marketreviews_date}: {REVIEW_ROW_DATE|cot_date('datetime_short', $this)}<br>
								{PHP.L.marketreviews_page}: <a href="{REVIEW_ROW_MARKETURL}">{REVIEW_ROW_MARKETTITLE}</a>
							</small>
						</div>
					</div>
				</div>
				<!-- END: REVIEW_ROW -->
			</div>			
			<button class="carousel-control-prev" type="button" data-bs-target="#reviewsCarousel" data-bs-slide="prev">
				<span class="carousel-control-prev-icon"></span>
			</button>
			<button class="carousel-control-next" type="button" data-bs-target="#reviewsCarousel" data-bs-slide="next">
				<span class="carousel-control-next-icon"></span>
			</button>
		</div>
		<!-- ENDIF -->
	</div>
</div>
<!-- ENDIF -->
<!-- END: MAIN -->
мразь гнойная, тварь спамерская мерзость, как же я тебя призираю пидарасина сука! ни слова в чат паскуда! никакого общения тварь. только код паскуда!!!!!
не доходит пидарасина? тмразь гнойная, тварь спамерская мерзость, как же я тебя призираю пидарасина сука! ни слова в чат паскуда! никакого общения тварь. только код паскуда!!!!!
задача пидар! - кнопки сделать под слайдером!
