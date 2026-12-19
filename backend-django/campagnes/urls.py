from rest_framework.routers import DefaultRouter

from .views import CampagneViewSet, CycleProductionViewSet

router = DefaultRouter()

router.register(
    r"campagnes",
    CampagneViewSet,
    basename="campagne",
)

router.register(
    r"cycles-production",
    CycleProductionViewSet,
    basename="cycle-production",
)

urlpatterns = router.urls