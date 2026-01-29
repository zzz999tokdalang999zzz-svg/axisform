<footer class="footer"> 
	<div class="footer-container">
		<!-- Company Info -->
		<div class="footer-section footer-about">
			<h3 class="footer-logo">Axis & Form</h3>
				<p class="footer-description">Chuyên cung cấp nội thất cao cấp, thiết kế tinh tế cho mọi không gian sống. Với hơn 10 năm kinh nghiệm, chúng tôi cam kết mang đến sản phẩm chất lượng và dịch vụ hoàn hảo nhất.</p>
				<div class="footer-social">
					<a href="#" class="social-link">Facebook</a>
					<a href="#" class="social-link">Instagram</a>
					<a href="#" class="social-link">YouTube</a>
				</div>
			</div>

			<!-- Quick Links -->
			<div class="footer-section">
				<h4 class="footer-title">Sản phẩm</h4>
				<ul class="footer-links">
					<li><a href="#">Phòng khách</a></li>
					<li><a href="#">Phòng ngủ</a></li>
					<li><a href="#">Phòng bếp</a></li>
					<li><a href="#">Văn phòng</a></li>
					<li><a href="#">Trang trí nội thất</a></li>
				</ul>
			</div>

			<!-- Customer Service -->
			<div class="footer-section">
				<h4 class="footer-title">Hỗ trợ khách hàng</h4>
				<ul class="footer-links">
					<li><a href="#">Chính sách bảo hành</a></li>
					<li><a href="#">Hướng dẫn đặt hàng</a></li>
					<li><a href="#">Chính sách đổi trả</a></li>
					<li><a href="#">Phương thức thanh toán</a></li>
					<li><a href="#">Câu hỏi thường gặp</a></li>
				</ul>
			</div>

			<!-- Partnership - NEW -->
			<div class="footer-section">
				<h4 class="footer-title">Cộng tác với chúng tôi</h4>
				<ul class="footer-links">
					<li><a href="<?php echo e(route('role-request.create')); ?>" style="color: #ffd700; font-weight: 600;">⭐ Trở thành Affiliate</a></li>
					<li><a href="<?php echo e(route('role-request.my-requests')); ?>">📋 Yêu cầu của tôi</a></li>
					<li><a href="#" onclick="alert('Vui lòng liên hệ: partner@rayafurniture.com')">� Hợp tác kinh doanh</a></li>
					<li><a href="mailto:partner@rayafurniture.com">📧 Email: partner@rayafurniture.com</a></li>
				</ul>
			</div>

			<!-- Contact Info -->
			<div class="footer-section">
				<h4 class="footer-title">Liên hệ</h4>
				<div class="footer-contact">
					<div class="contact-item">
						<strong>Địa chỉ:</strong>
						<p>123 Đường Nguyễn Văn Linh, Quận 7, TP. Hồ Chí Minh</p>
					</div>
					<div class="contact-item">
						<strong>Hotline:</strong>
						<p>1900 1234 (8:00 - 22:00)</p>
					</div>
					<div class="contact-item">
						<strong>Email:</strong>
						<p>contact@rayafurniture.com</p>
					</div>
					<div class="contact-item">
						<strong>Giờ làm việc:</strong>
						<p>Thứ 2 - Chủ nhật: 8:00 - 22:00</p>
					</div>
				</div>
			</div>
		</div>

		<!-- Footer Bottom -->
		<div class="footer-bottom">
			<div class="footer-bottom-content">
				<p>&copy; 2025 RAYA FURNITURE. Tất cả quyền được bảo lưu.</p>
				<div class="footer-legal">
					<a href="#">Điều khoản sử dụng</a>
					<span class="separator">|</span>
					<a href="#">Chính sách bảo mật</a>
				</div>
			</div>
		</div>
	</div

</footer>

<style>
	.footer {
		background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
		color: #fff;
		padding: 60px 0 0 0;
		width: 100%;
		margin: 0;
		font-family: 'Roboto', sans-serif;
		bottom: 0
	}

	.footer-container {
		max-width: 1400px;
		margin: 0 auto;
		padding: 0 40px 40px;
		display: grid;
		grid-template-columns: 2fr 1fr 1fr 1fr 1.2fr;
		gap: 50px;
	}

	/* Company Section */
	.footer-about {
		padding-right: 20px;
	}

	.footer-logo {
		font-size: 28px;
		font-weight: 700;
		color: #fff;
		margin-bottom: 20px;
		letter-spacing: 1px;
	}

	.footer-description {
		line-height: 1.8;
		color: rgba(255, 255, 255, 0.85);
		margin-bottom: 25px;
		font-size: 14px;
	}

	.footer-social {
		display: flex;
		gap: 12px;
		flex-wrap: wrap;
	}

	.social-link {
		padding: 10px 20px;
		background: rgba(255, 255, 255, 0.1);
		color: #fff;
		text-decoration: none;
		border-radius: 6px;
		font-size: 14px;
		font-weight: 500;
		transition: all 0.3s ease;
		backdrop-filter: blur(10px);
	}

	.social-link:hover {
		background: rgba(255, 255, 255, 0.95);
		color: #1e3c72;
		transform: translateY(-2px);
	}

	/* Section Titles */
	.footer-title {
		font-size: 18px;
		font-weight: 600;
		color: #fff;
		margin-bottom: 20px;
		position: relative;
		padding-bottom: 10px;
	}

	.footer-title::after {
		content: '';
		position: absolute;
		left: 0;
		bottom: 0;
		width: 40px;
		height: 3px;
		background: rgba(255, 255, 255, 0.6);
		border-radius: 2px;
	}

	/* Links */
	.footer-links {
		list-style: none;
		padding: 0;
		margin: 0;
	}

	.footer-links li {
		margin-bottom: 12px;
	}

	.footer-links a {
		color: rgba(255, 255, 255, 0.85);
		text-decoration: none;
		font-size: 14px;
		transition: all 0.3s ease;
		display: inline-block;
	}

	.footer-links a:hover {
		color: #fff;
		padding-left: 5px;
	}

	/* Contact Info */
	.footer-contact {
		display: flex;
		flex-direction: column;
		gap: 18px;
	}

	.contact-item strong {
		display: block;
		color: #fff;
		font-size: 14px;
		margin-bottom: 5px;
		font-weight: 600;
	}

	.contact-item p {
		color: rgba(255, 255, 255, 0.85);
		font-size: 14px;
		line-height: 1.6;
		margin: 0;
	}

	/* Footer Bottom */
	.footer-bottom {
		background: rgba(0, 0, 0, 0.2);
		padding: 25px 0;
		border-top: 1px solid rgba(255, 255, 255, 0.1);
	}

	.footer-bottom-content {
		max-width: 1400px;
		margin: 0 auto;
		padding: 0 40px;
		display: flex;
		justify-content: space-between;
		align-items: center;
		flex-wrap: wrap;
		gap: 15px;
	}

	.footer-bottom p {
		color: rgba(255, 255, 255, 0.8);
		font-size: 14px;
		margin: 0;
	}

	.footer-legal {
		display: flex;
		align-items: center;
		gap: 15px;
	}

	.footer-legal a {
		color: rgba(255, 255, 255, 0.8);
		text-decoration: none;
		font-size: 14px;
		transition: color 0.3s;
	}

	.footer-legal a:hover {
		color: #fff;
	}

	.footer-legal .separator {
		color: rgba(255, 255, 255, 0.4);
	}

	/* Responsive */
	@media (max-width: 1200px) {
		.footer-container {
			grid-template-columns: 2fr 1fr 1fr;
			gap: 40px;
		}
		
		.footer-about {
			grid-column: 1 / -1;
		}
	}

	@media (max-width: 768px) {
		.footer {
			padding: 40px 0 0;
		}

		.footer-container {
			grid-template-columns: 1fr;
			gap: 35px;
			padding: 0 20px 30px;
		}

		.footer-about {
			grid-column: auto;
		}

		.footer-bottom-content {
			flex-direction: column;
			text-align: center;
			padding: 0 20px;
		}

		.footer-legal {
			justify-content: center;
		}
	}
</style>
<?php /**PATH D:\laravel-app - Copy - Copy\resources\views/footer.blade.php ENDPATH**/ ?>