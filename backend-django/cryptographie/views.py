from rest_framework.decorators import api_view, permission_classes
from rest_framework.response import Response
from rest_framework import status

from config.permissions import InternalServicePermission
from .services.crypto_service import execute_crypto


@api_view(["POST"])
@permission_classes([InternalServicePermission])
def crypto_api(request):
    try:
        result = execute_crypto(request.data)
        return Response(result, status=status.HTTP_200_OK)

    except ValueError as error:
        return Response(
            {"error": str(error)},
            status=status.HTTP_400_BAD_REQUEST
        )

    except Exception:
        return Response(
            {"error": "Service cryptographique indisponible."},
            status=status.HTTP_500_INTERNAL_SERVER_ERROR
        )
