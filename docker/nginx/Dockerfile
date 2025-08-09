# docker/nginx/Dockerfile

FROM nginx:1.27-alpine

# Copy file cấu hình nginx từ máy host vào image
COPY default.conf /etc/nginx/conf.d/default.conf

# Làm thư mục làm việc mặc định (không bắt buộc nhưng tốt nên có)
WORKDIR /var/www/html

# Lệnh để nginx chạy mãi (không thoát container)
CMD ["nginx", "-g", "daemon off;"]
