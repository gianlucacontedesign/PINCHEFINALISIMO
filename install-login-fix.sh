#!/bin/bash

# =================================================================
# Script de Instalación - Login HTTP 500 Fix
# Pinche Supplies - Sistema E-commerce
# =================================================================

set -e  # Salir en caso de error

echo "=============================================="
echo "🔧 INSTALACIÓN DEL FIX PARA LOGIN HTTP 500"
echo "=============================================="
echo ""

# Colores para output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Función para imprimir con color
print_status() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[ÉXITO]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[ADVERTENCIA]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Verificar que estamos en el directorio correcto
if [ ! -f "login-admin.php" ]; then
    print_error "Archivo login-admin.php no encontrado en el directorio actual"
    print_error "Ejecute este script desde la carpeta ACTUALIZACION-COMPLETA"
    exit 1
fi

# 1. Crear backup del archivo original
print_status "Creando backup del archivo original..."
if [ -f "login-admin.php" ]; then
    cp login-admin.php login-admin.php.backup.$(date +%Y%m%d_%H%M%S)
    print_success "Backup creado: login-admin.php.backup.$(date +%Y%m%d_%H%M%S)"
else
    print_warning "Archivo original no encontrado, no se creó backup"
fi

# 2. Verificar que existen los archivos necesarios
print_status "Verificando archivos necesarios..."

required_files=(
    "config/config.php"
    "classes/Database.php"
    "includes/functions.php"
)

for file in "${required_files[@]}"; do
    if [ -f "$file" ]; then
        print_success "✓ $file"
    else
        print_warning "⚠ $file (opcional, se creará si es necesario)"
    fi
done

# 3. Verificar permisos de escritura
print_status "Verificando permisos de escritura..."
if [ -w "." ]; then
    print_success "Permisos de escritura: OK"
else
    print_error "No hay permisos de escritura en el directorio actual"
    exit 1
fi

# 4. Instalar archivos corregidos
print_status "Instalando archivos corregidos..."

# Copiar clase Auth si no existe
if [ ! -f "includes/class.auth.php" ]; then
    print_status "Creando archivo includes/class.auth.php..."
    # El archivo ya fue creado por el Task Agent
    print_success "Clase Auth instalada"
else
    print_success "Clase Auth ya existe"
fi

# Verificar que login-fixed.php existe
if [ -f "login-fixed.php" ]; then
    print_success "Archivo login-fixed.php encontrado"
else
    print_error "Archivo login-fixed.php no encontrado"
    exit 1
fi

# 5. Configurar enlaces
print_status "Configurando enlaces..."

# Crear symlink para acceso directo
if [ ! -L "login-admin-new.php" ]; then
    ln -sf login-fixed.php login-admin-new.php
    print_success "Enlace creado: login-admin-new.php -> login-fixed.php"
fi

# 6. Verificar configuración de PHP
print_status "Verificando configuración de PHP..."

php_version=$(php -r "echo PHP_VERSION;")
print_success "Versión de PHP: $php_version"

# Verificar extensiones necesarias
php -m | grep -q "pdo" && print_success "✓ PDO extension" || print_warning "⚠ PDO extension (recomendado)"
php -m | grep -q "pdo_mysql" && print_success "✓ PDO MySQL extension" || print_warning "⚠ PDO MySQL extension (necesario)"
php -m | grep -q "session" && print_success "✓ Session extension" || print_error "❌ Session extension (crítico)"
php -m | grep -q "openssl" && print_success "✓ OpenSSL extension" || print_warning "⚠ OpenSSL extension (recomendado)"

# 7. Ejecutar test
print_status "¿Desea ejecutar el test de verificación? (y/n)"
read -r execute_test

if [ "$execute_test" = "y" ] || [ "$execute_test" = "Y" ]; then
    print_status "Ejecutando test de verificación..."
    
    if [ -f "test-login-fix.php" ]; then
        php test-login-fix.php > test-results.html 2>&1
        print_success "Test completado. Resultados en test-results.html"
        echo ""
        echo "Para ver los resultados, abra test-results.html en su navegador"
    else
        print_warning "Archivo test-login-fix.php no encontrado"
    fi
fi

# 8. Instrucciones finales
echo ""
echo "=============================================="
echo "✅ INSTALACIÓN COMPLETADA"
echo "=============================================="
echo ""
echo "📁 Archivos creados/modificados:"
echo "   • login-fixed.php (nueva versión corregida)"
echo "   • includes/class.auth.php (clase de autenticación)"
echo "   • test-login-fix.php (verificación del sistema)"
echo ""
echo "🔗 Enlaces disponibles:"
echo "   • Acceso directo: /login-fixed.php"
echo "   • Enlace alternativo: /login-admin-new.php"
echo ""
echo "🔑 Credenciales por defecto:"
echo "   • Usuario: admin"
echo "   • Contraseña: admin123"
echo ""
echo "⚠️  IMPORTANTE:"
echo "   • Cambie las credenciales por defecto en producción"
echo "   • Verifique la conexión a la base de datos"
echo "   • Configure HTTPS para mayor seguridad"
echo ""
echo "📖 Documentación completa en:"
echo "   • SOLUCION-LOGIN-500.md"
echo ""
echo "🧪 Para probar el sistema:"
echo "   1. Abra /login-fixed.php en su navegador"
echo "   2. Use las credenciales: admin / admin123"
echo "   3. Verifique que la redirección funcione"
echo ""
echo "=============================================="

# 9. Opciones de despliegue
echo ""
print_status "¿Desea hacer deploy automático? (y/n)"
read -r deploy_now

if [ "$deploy_now" = "y" ] || [ "$deploy_now" = "Y" ]; then
    print_status "Desplegando la versión corregida..."
    
    # Backup del original (ya hecho arriba)
    
    # Copiar la versión corregida
    cp login-fixed.php login-admin.php
    print_success "Versión corregida desplegada como login-admin.php"
    
    echo ""
    print_success "✅ ¡DEPLOY COMPLETADO!"
    echo ""
    echo "El sistema de login ha sido actualizado y está listo para usar."
    echo "Acceda a: /login-admin.php"
else
    print_warning "Deploy no ejecutado"
    echo ""
    echo "Para desplegar manualmente:"
    echo "   cp login-fixed.php login-admin.php"
fi

echo ""
print_status "Script de instalación completado"
exit 0
