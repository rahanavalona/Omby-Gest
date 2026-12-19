from rest_framework.routers import DefaultRouter
from .views import VaccinViewSet, VaccinationViewSet

router = DefaultRouter()

router.register(r'vaccins', VaccinViewSet, basename='vaccin')
router.register(r'vaccinations', VaccinationViewSet, basename='vaccination')

urlpatterns = router.urls
